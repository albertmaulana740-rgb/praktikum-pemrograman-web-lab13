<?php
/**
 * Class Form (Praktikum 10)
 * Membuat form HTML secara dinamis dari daftar field.
 */
class Form
{
    private $action;
    private $method;
    private $fields = [];
    private $submitLabel;

    public function __construct($action = "", $method = "post", $submitLabel = "Simpan")
    {
        $this->action = $action;
        $this->method = $method;
        $this->submitLabel = $submitLabel;
    }

    public function addField($name, $label, $type = "text", $value = "", $attrs = "")
    {
        $this->fields[] = compact("name", "label", "type", "value", "attrs");
        return $this;
    }

    private function e($s)
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, "UTF-8");
    }

    public function render()
    {
        $html = '<form method="' . $this->e($this->method) . '" action="' . $this->e($this->action) . '">' . "\n";
        $html .= "  " . Csrf::field() . "\n";
        foreach ($this->fields as $f) {
            $n = $this->e($f["name"]);
            $html .= '  <label for="' . $n . '">' . $this->e($f["label"]) . "</label>\n";
            if ($f["type"] === "textarea") {
                $html .= '  <textarea id="' . $n . '" name="' . $n . '" rows="6" ' . $f["attrs"] . '>'
                       . $this->e($f["value"]) . "</textarea>\n";
            } else {
                // Password tidak pernah diisi ulang ke form.
                $val = $f["type"] === "password" ? "" : $this->e($f["value"]);
                $html .= '  <input id="' . $n . '" type="' . $this->e($f["type"]) . '" name="' . $n
                       . '" value="' . $val . '" ' . $f["attrs"] . ">\n";
            }
        }
        $html .= '  <button type="submit">' . $this->e($this->submitLabel) . "</button>\n</form>\n";
        return $html;
    }

    public function display()
    {
        echo $this->render();
    }
}
