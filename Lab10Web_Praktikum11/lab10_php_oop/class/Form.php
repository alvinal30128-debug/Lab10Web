<?php
/**
 * Class Form - membuat form HTML secara dinamis.
 * Tipe field: text, password, textarea, select, radio, checkbox, date, email, number.
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];
    private $csrf   = null;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * @param string $name    nama field (atribut name)
     * @param string $label   label yang ditampilkan
     * @param string $type    tipe field
     * @param array  $options pilihan untuk select/radio/checkbox (nilai => label)
     * @param array  $attrs   atribut tambahan: required, default, placeholder
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email", "number"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attrs" => $attrs
        ];
    }

    // Mengisi ulang nilai field (mis. dari $_POST atau data database)
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    // Pesan kesalahan per field: ["nama" => "Nama wajib diisi."]
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    // Menambahkan hidden field token CSRF
    public function setCsrf($token)
    {
        $this->csrf = $token;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    // Nilai saat ini: hasil setValues() diutamakan, lalu nilai default
    private function currentValue($field)
    {
        if (array_key_exists($field["name"], $this->values)) {
            return $this->values[$field["name"]];
        }
        return $field["attrs"]["default"] ?? "";
    }

    private function required($field)
    {
        return !empty($field["attrs"]["required"]) ? " required" : "";
    }

    // Atribut tambahan opsional: minlength dan autocomplete
    private function extra($field)
    {
        $out = "";
        if (!empty($field["attrs"]["minlength"])) {
            $out .= ' minlength="' . (int)$field["attrs"]["minlength"] . '"';
        }
        if (!empty($field["attrs"]["autocomplete"])) {
            $out .= ' autocomplete="' . $this->e($field["attrs"]["autocomplete"]) . '"';
        }
        return $out;
    }

    private function placeholder($field)
    {
        return isset($field["attrs"]["placeholder"])
            ? ' placeholder="' . $this->e($field["attrs"]["placeholder"]) . '"' : "";
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" class="form">';
        if ($this->csrf !== null) {
            echo '<input type="hidden" name="csrf" value="' . $this->e($this->csrf) . '">';
        }
        echo '<table class="form-table">';

        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $value = $this->currentValue($field);
            $req   = $this->required($field);
            $ph    = $this->placeholder($field) . $this->extra($field);
            $mark  = $req ? ' <span class="wajib">*</span>' : '';

            echo '<tr><td class="label"><label>' . $this->e($field["label"]) . $mark . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . $ph . '>'
                        . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? " checked" : "";
                        echo '<label class="opsi"><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $dipilih = is_array($value) ? array_map('strval', $value) : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $dipilih, true) ? " checked" : "";
                        echo '<label class="opsi"><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    // Password tidak pernah diisi ulang
                    echo '<input type="password" name="' . $name . '"' . $req . $ph . '>';
                    break;

                default: // text, date, email, number
                    echo '<input type="' . $this->e($field["type"]) . '" name="' . $name
                        . '" value="' . $this->e(is_array($value) ? "" : $value) . '"' . $req . $ph . '>';
            }

            if (!empty($this->errors[$field["name"]])) {
                echo '<div class="pesan-error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit" class="btn">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
