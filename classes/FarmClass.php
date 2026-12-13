<?php
/*
 * AI Contribution: 25%
 * Independent Contribution: 75%
 *
 * AI-assisted section: Reviewing the class access guard and file-level routing protection.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../core/db_class.php';

class FarmClass extends Database
{
    private $animalSource = 'SELECT animal_id AS id, tag_code AS label FROM ez_animals ORDER BY tag_code';

    private function definition($entity)
    {
        $animals = $this->animalSource;
        $definitions = [
            'animal' => [
                'title' => 'Animal Inventory',
                'table' => 'ez_animals',
                'pk' => 'animal_id',
                'list' => 'SELECT a.*, c.cat_name FROM ez_animals a JOIN ez_categories c ON c.cat_id = a.animal_cat ORDER BY a.animal_id DESC',
                'columns' => ['tag_code' => 'Tag', 'cat_name' => 'Type', 'breed' => 'Breed', 'quantity' => 'Quantity', 'housing' => 'Housing', 'acquired_date' => 'Acquired', 'status' => 'Status'],
                'labelled' => ['status'],
                'actions' => ['edit' => true, 'delete' => true],
                'fields' => [
                    'tag_code' => ['label' => 'Tag / batch code', 'type' => 'text', 'required' => true, 'max' => 30],
                    'animal_cat' => ['label' => 'Animal type', 'type' => 'select', 'required' => true, 'int' => true, 'source' => 'SELECT cat_id AS id, cat_name AS label FROM ez_categories ORDER BY cat_name'],
                    'breed' => ['label' => 'Breed', 'type' => 'text', 'max' => 80],
                    'quantity' => ['label' => 'Opening quantity', 'type' => 'integer', 'required' => true, 'create_only' => true],
                    'housing' => ['label' => 'Pen / cage', 'type' => 'text', 'max' => 80],
                    'acquired_date' => ['label' => 'Acquired date', 'type' => 'date', 'required' => true],
                    'status' => ['label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['active' => 'Active', 'closed' => 'Closed']],
                    'notes' => ['label' => 'Notes', 'type' => 'textarea'],
                ],
            ],
            'movement' => [
                'title' => 'Inventory Movements',
                'table' => 'ez_animal_movements',
                'pk' => 'movement_id',
                'list' => 'SELECT m.*, a.tag_code, c.customer_name FROM ez_animal_movements m JOIN ez_animals a ON a.animal_id = m.animal_id LEFT JOIN ez_customer c ON c.customer_id = m.recorded_by ORDER BY m.movement_id DESC',
                'columns' => ['movement_date' => 'Date', 'tag_code' => 'Group', 'movement_type' => 'Type', 'quantity' => 'Quantity', 'note' => 'Note', 'customer_name' => 'Recorded by'],
                'labelled' => ['movement_type'],
                'actions' => ['edit' => false, 'delete' => false],
                'fields' => [
                    'animal_id' => ['label' => 'Animal group', 'type' => 'select', 'required' => true, 'int' => true, 'source' => $animals],
                    'movement_type' => ['label' => 'Movement type', 'type' => 'select', 'required' => true, 'options' => ['birth' => 'Birth', 'purchase' => 'Purchase', 'sale' => 'Sale', 'death' => 'Death', 'adjustment_in' => 'Adjustment In', 'adjustment_out' => 'Adjustment Out']],
                    'quantity' => ['label' => 'Quantity', 'type' => 'integer', 'required' => true, 'min' => 1],
                    'movement_date' => ['label' => 'Date', 'type' => 'date', 'required' => true],
                    'note' => ['label' => 'Note', 'type' => 'text', 'max' => 255],
                ],
            ],
            'health' => [
                'title' => 'Health Records',
                'table' => 'ez_health_records',
                'pk' => 'health_id',
                'list' => 'SELECT h.*, a.tag_code FROM ez_health_records h JOIN ez_animals a ON a.animal_id = h.animal_id ORDER BY h.record_date DESC, h.health_id DESC',
                'columns' => ['tag_code' => 'Group', 'record_date' => 'Date', 'avg_weight_kg' => 'Avg. weight (kg)', 'health_condition' => 'Condition', 'observations' => 'Observations'],
                'labelled' => ['health_condition'],
                'actions' => ['edit' => true, 'delete' => true],
                'fields' => [
                    'animal_id' => ['label' => 'Animal group', 'type' => 'select', 'required' => true, 'int' => true, 'source' => $animals],
                    'record_date' => ['label' => 'Date', 'type' => 'date', 'required' => true],
                    'avg_weight_kg' => ['label' => 'Average weight (kg)', 'type' => 'decimal'],
                    'health_condition' => ['label' => 'Condition', 'type' => 'select', 'required' => true, 'options' => ['healthy' => 'Healthy', 'fair' => 'Fair', 'poor' => 'Poor']],
                    'observations' => ['label' => 'Observations', 'type' => 'textarea'],
                ],
            ],
            'sick' => [
                'title' => 'Sick Animals',
                'table' => 'ez_sick_cases',
                'pk' => 'sick_id',
                'list' => 'SELECT s.*, a.tag_code FROM ez_sick_cases s JOIN ez_animals a ON a.animal_id = s.animal_id ORDER BY s.reported_date DESC, s.sick_id DESC',
                'columns' => ['sick_id' => 'Case', 'tag_code' => 'Group', 'affected_count' => 'Affected', 'reported_date' => 'Reported', 'symptoms' => 'Symptoms', 'diagnosis' => 'Diagnosis', 'status' => 'Status'],
                'labelled' => ['status'],
                'actions' => ['edit' => true, 'delete' => true],
                'fields' => [
                    'animal_id' => ['label' => 'Animal group', 'type' => 'select', 'required' => true, 'int' => true, 'source' => $animals],
                    'affected_count' => ['label' => 'Number affected', 'type' => 'integer', 'required' => true, 'min' => 1],
                    'reported_date' => ['label' => 'Date reported', 'type' => 'date', 'required' => true],
                    'symptoms' => ['label' => 'Symptoms', 'type' => 'textarea', 'required' => true],
                    'diagnosis' => ['label' => 'Diagnosis', 'type' => 'text', 'max' => 255],
                    'status' => ['label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['under_treatment' => 'Under Treatment', 'isolated' => 'Isolated', 'recovered' => 'Recovered', 'deceased' => 'Deceased']],
                ],
            ],
            'treatment' => [
                'title' => 'Treatments',
                'table' => 'ez_treatments',
                'pk' => 'treatment_id',
                'list' => 'SELECT t.*, a.tag_code FROM ez_treatments t JOIN ez_sick_cases s ON s.sick_id = t.sick_id JOIN ez_animals a ON a.animal_id = s.animal_id ORDER BY t.treatment_date DESC, t.treatment_id DESC',
                'columns' => ['sick_id' => 'Case', 'tag_code' => 'Group', 'treatment_date' => 'Date', 'medication' => 'Medication', 'dosage' => 'Dosage', 'administered_by' => 'Given by'],
                'labelled' => [],
                'actions' => ['edit' => true, 'delete' => true],
                'fields' => [
                    'sick_id' => ['label' => 'Sick case', 'type' => 'select', 'required' => true, 'int' => true, 'source' => "SELECT s.sick_id AS id, CONCAT('Case ', s.sick_id, ' - ', a.tag_code, ' - ', s.reported_date) AS label FROM ez_sick_cases s JOIN ez_animals a ON a.animal_id = s.animal_id ORDER BY s.sick_id DESC"],
                    'treatment_date' => ['label' => 'Date', 'type' => 'date', 'required' => true],
                    'medication' => ['label' => 'Medication', 'type' => 'text', 'required' => true, 'max' => 150],
                    'dosage' => ['label' => 'Dosage', 'type' => 'text', 'required' => true, 'max' => 100],
                    'administered_by' => ['label' => 'Administered by', 'type' => 'text', 'required' => true, 'max' => 100],
                    'notes' => ['label' => 'Notes', 'type' => 'textarea'],
                ],
            ],
            'vaccination' => [
                'title' => 'Vaccinations',
                'table' => 'ez_vaccinations',
                'pk' => 'vaccination_id',
                'list' => 'SELECT v.*, a.tag_code FROM ez_vaccinations v JOIN ez_animals a ON a.animal_id = v.animal_id ORDER BY v.scheduled_date DESC, v.vaccination_id DESC',
                'columns' => ['tag_code' => 'Group', 'vaccine_name' => 'Vaccine', 'scheduled_date' => 'Scheduled', 'administered_date' => 'Given', 'status' => 'Status'],
                'labelled' => ['status'],
                'actions' => ['edit' => true, 'delete' => true],
                'fields' => [
                    'animal_id' => ['label' => 'Animal group', 'type' => 'select', 'required' => true, 'int' => true, 'source' => $animals],
                    'vaccine_name' => ['label' => 'Vaccine', 'type' => 'text', 'required' => true, 'max' => 120],
                    'scheduled_date' => ['label' => 'Scheduled date', 'type' => 'date', 'required' => true],
                    'administered_date' => ['label' => 'Administered date', 'type' => 'date'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['scheduled' => 'Scheduled', 'completed' => 'Completed', 'missed' => 'Missed']],
                    'notes' => ['label' => 'Notes', 'type' => 'textarea'],
                ],
            ],
            'task' => [
                'title' => 'Daily Farm Tasks',
                'table' => 'ez_farm_tasks',
                'pk' => 'task_id',
                'list' => 'SELECT * FROM ez_farm_tasks ORDER BY due_date DESC, task_id DESC',
                'columns' => ['title' => 'Task', 'assigned_to' => 'Assigned to', 'due_date' => 'Due', 'status' => 'Status'],
                'labelled' => ['status'],
                'actions' => ['edit' => true, 'delete' => true],
                'fields' => [
                    'title' => ['label' => 'Task', 'type' => 'text', 'required' => true, 'max' => 150],
                    'details' => ['label' => 'Details', 'type' => 'textarea'],
                    'assigned_to' => ['label' => 'Assigned to', 'type' => 'text', 'max' => 100],
                    'due_date' => ['label' => 'Due date', 'type' => 'date', 'required' => true],
                    'status' => ['label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['pending' => 'Pending', 'in_progress' => 'In Progress', 'done' => 'Done']],
                ],
            ],
        ];
        return $definitions[$entity] ?? null;
    }

    public function entityExists($entity)
    {
        return $this->definition($entity) !== null;
    }

    public function getDefinition($entity)
    {
        $definition = $this->definition($entity);
        unset($definition['list'], $definition['table'], $definition['fields']);
        return $definition;
    }

    public function getFieldNames($entity)
    {
        return array_keys($this->definition($entity)['fields']);
    }

    public function getSelectOptions(array $field)
    {
        if (isset($field['options'])) {
            return $field['options'];
        }
        $options = [];
        foreach ($this->rows($field['source']) as $row) {
            $options[$row['id']] = $row['label'];
        }
        return $options;
    }

    public function getFormFields($entity, $isUpdate)
    {
        $fields = [];
        foreach ($this->definition($entity)['fields'] as $name => $field) {
            if ($isUpdate && !empty($field['create_only'])) {
                continue;
            }
            if ($field['type'] === 'select') {
                $field['options'] = $this->getSelectOptions($field);
            }
            unset($field['source']);
            $fields[$name] = $field;
        }
        return $fields;
    }

    public function getEntityRows($entity)
    {
        return $this->rows($this->definition($entity)['list']);
    }

    public function getEntityById($entity, $id)
    {
        $definition = $this->definition($entity);
        return $this->row('SELECT * FROM ' . $definition['table'] . ' WHERE ' . $definition['pk'] . ' = ?', 'i', [$id]);
    }

    public function validateEntity($entity, array $data, $isUpdate)
    {
        $errors = [];
        $clean = [];
        foreach ($this->definition($entity)['fields'] as $name => $field) {
            if ($isUpdate && !empty($field['create_only'])) {
                continue;
            }
            $value = isset($data[$name]) ? trim((string) $data[$name]) : '';
            $label = $field['label'];
            if ($value === '') {
                if (!empty($field['required'])) {
                    $errors[] = "$label is required.";
                }
                $clean[$name] = null;
                continue;
            }
            if (isset($field['max']) && mb_strlen($value) > $field['max']) {
                $errors[] = "$label must be at most {$field['max']} characters.";
            }
            if ($field['type'] === 'integer') {
                if (!ctype_digit($value) || strlen($value) > 9 || (int) $value < ($field['min'] ?? 0)) {
                    $errors[] = "$label must be a whole number" . (isset($field['min']) ? " of at least {$field['min']}." : '.');
                } else {
                    $value = (int) $value;
                }
            } elseif ($field['type'] === 'decimal') {
                if (!is_numeric($value) || (float) $value < 0 || (float) $value > 9999.99) {
                    $errors[] = "$label is invalid.";
                } else {
                    $value = (float) $value;
                }
            } elseif ($field['type'] === 'date') {
                $date = DateTime::createFromFormat('Y-m-d', $value);
                if (!$date || $date->format('Y-m-d') !== $value) {
                    $errors[] = "$label is not a valid date.";
                }
            } elseif ($field['type'] === 'select') {
                if (!array_key_exists($value, $this->getSelectOptions($field))) {
                    $errors[] = "$label is invalid.";
                } elseif (!empty($field['int'])) {
                    $value = (int) $value;
                }
            }
            $clean[$name] = $value;
        }
        if ($entity === 'vaccination' && !$errors) {
            if (($clean['status'] === 'completed') !== ($clean['administered_date'] !== null)) {
                $errors[] = 'Enter an administered date only when the status is Completed.';
            }
        }
        return ['errors' => $errors, 'clean' => $clean];
    }

    private function bindType(array $field)
    {
        if ($field['type'] === 'integer' || !empty($field['int'])) {
            return 'i';
        }
        return $field['type'] === 'decimal' ? 'd' : 's';
    }

    public function saveEntity($entity, $id, array $clean)
    {
        $definition = $this->definition($entity);
        $columns = array_keys($clean);
        $types = '';
        $values = array_values($clean);
        foreach ($columns as $name) {
            $types .= $this->bindType($definition['fields'][$name]);
        }
        if ($id > 0) {
            $set = implode(', ', array_map(function ($column) {
                return $column . ' = ?';
            }, $columns));
            $this->execute('UPDATE ' . $definition['table'] . ' SET ' . $set . ' WHERE ' . $definition['pk'] . ' = ?', $types . 'i', array_merge($values, [$id]));
            return $id;
        }
        $marks = implode(', ', array_fill(0, count($columns), '?'));
        $this->execute('INSERT INTO ' . $definition['table'] . ' (' . implode(', ', $columns) . ') VALUES (' . $marks . ')', $types, $values);
        return (int) $this->conn->insert_id;
    }

    public function deleteEntity($entity, $id)
    {
        $definition = $this->definition($entity);
        try {
            return $this->execute('DELETE FROM ' . $definition['table'] . ' WHERE ' . $definition['pk'] . ' = ?', 'i', [$id]) > 0;
        } catch (mysqli_sql_exception $exception) {
            if ((int) $exception->getCode() === 1451) {
                return false;
            }
            throw $exception;
        }
    }

    public function recordMovement($animalId, $type, $quantity, $date, $note, $userId)
    {
        $change = in_array($type, ['birth', 'purchase', 'adjustment_in'], true) ? $quantity : -$quantity;
        $this->conn->begin_transaction();
        try {
            $animal = $this->row('SELECT quantity FROM ez_animals WHERE animal_id = ? FOR UPDATE', 'i', [$animalId]);
            if (!$animal || $animal['quantity'] + $change < 0) {
                throw new RuleException('The quantity is more than the current inventory of that group.');
            }
            $this->execute('UPDATE ez_animals SET quantity = ? WHERE animal_id = ?', 'ii', [$animal['quantity'] + $change, $animalId]);
            $this->execute(
                'INSERT INTO ez_animal_movements (animal_id, movement_type, quantity, movement_date, note, recorded_by) VALUES (?, ?, ?, ?, ?, ?)',
                'isissi',
                [$animalId, $type, $quantity, $date, $note, $userId]
            );
            $this->conn->commit();
            return true;
        } catch (Throwable $exception) {
            $this->conn->rollback();
            throw $exception;
        }
    }

    public function getTotalAnimals()
    {
        return (int) $this->scalar("SELECT COALESCE(SUM(quantity), 0) FROM ez_animals WHERE status = 'active'");
    }

    public function getOpenSickCount()
    {
        return (int) $this->scalar("SELECT COUNT(*) FROM ez_sick_cases WHERE status IN ('under_treatment', 'isolated')");
    }

    public function getVaccinationsDueBy($date)
    {
        return $this->rows("SELECT v.vaccine_name, v.scheduled_date, a.tag_code FROM ez_vaccinations v JOIN ez_animals a ON a.animal_id = v.animal_id WHERE v.status = 'scheduled' AND v.scheduled_date <= ? ORDER BY v.scheduled_date", 's', [$date]);
    }

    public function getTasksDueBy($date)
    {
        return $this->rows("SELECT title, due_date, assigned_to FROM ez_farm_tasks WHERE status <> 'done' AND due_date <= ? ORDER BY due_date", 's', [$date]);
    }
}
