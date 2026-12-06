<?php
class Form
{
    private $fields = [];
    private $values = [];
    private $errors = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attr (opsional): "required" => true, "default" => nilai awal, "rows" => 4
     */
    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attr" => $attr
        ];
    }

    // Mengisi ulang form (data lama saat edit / saat validasi gagal)
    public function setValues(array $values) { $this->values = $values; }

    // Pesan kesalahan per field: ["nama_field" => "pesan"]
    public function setErrors(array $errors) { $this->errors = $errors; }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function valueOf($field)
    {
        if (array_key_exists($field["name"], $this->values)) {
            return $this->values[$field["name"]];
        }
        return $field["attr"]["default"] ?? ($field["type"] === "checkbox" ? [] : "");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name     = $this->e($field["name"]);
            $value    = $this->valueOf($field);
            $required = !empty($field["attr"]["required"]) ? " required" : "";

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    $rows = (int)($field["attr"]["rows"] ?? 4);
                    echo '<textarea name="' . $name . '" rows="' . $rows . '"' . $required . '>'
                        . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $required . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $required . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $dipilih = is_array($value) ? $value : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, array_map('strval', $dipilih), true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    // password tidak pernah diisi ulang
                    echo '<input type="password" name="' . $name . '"' . $required . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($value) . '"' . $required . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($value) . '"' . $required . '>';
            }

            if (isset($this->errors[$field["name"]])) {
                echo '<br><small style="color:#c00">' . $this->e($this->errors[$field["name"]]) . '</small>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
