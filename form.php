<?php
class Form {
    private $fields;
    private $action;
    private $submit;
    private $jumField;

    public function __construct($action, $submit)
    {
        $this->fields = array();
        $this->action = $action;
        $this->submit = $submit;
        $this->jumField = 0;
    }

    public function addField($name, $label)
    {
        $this->fields[$this->jumField] = array(
            'name' => $name,
            'label' => $label
        );
        $this->jumField++;
    }

    public function displayForm()
    {
        echo "<form action='".$this->action."' method='POST'>";

        foreach ($this->fields as $f) {
            echo "
            <div class='mb-3'>
                <label class='form-label fw-semibold'>".htmlspecialchars($f['label'])."</label>
                <input type='text' name='".htmlspecialchars($f['name'])."' class='form-control'>
            </div>";
        }

        echo "<button type='submit' class='btn btn-primary w-100'>".htmlspecialchars($this->submit)."</button>";
        echo "</form>";
    }
}
?>
