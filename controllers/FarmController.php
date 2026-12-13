<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing controller access protection and request coordination.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../classes/FarmClass.php';

class FarmController
{
    private $farm;

    public function __construct()
    {
        $this->farm = new FarmClass();
    }

    public function entityExists($entity)
    {
        return $this->farm->entityExists($entity);
    }

    public function getDefinition($entity)
    {
        return $this->farm->getDefinition($entity);
    }

    public function getFieldNames($entity)
    {
        return $this->farm->getFieldNames($entity);
    }

    public function getFormFields($entity, $isUpdate)
    {
        return $this->farm->getFormFields($entity, $isUpdate);
    }

    public function getEntityRows($entity)
    {
        return $this->farm->getEntityRows($entity);
    }

    public function getEntityById($entity, $id)
    {
        return $this->farm->getEntityById($entity, $id);
    }

    public function saveEntity($entity, $id, array $data, $userId = null)
    {
        if (!$this->farm->entityExists($entity)) {
            return ['success' => false, 'error' => 'Unknown record type.'];
        }
        if ($id > 0 && !$this->farm->getEntityById($entity, $id)) {
            return ['success' => false, 'error' => 'Record not found.'];
        }
        $checked = $this->farm->validateEntity($entity, $data, $id > 0);
        if ($checked['errors']) {
            return ['success' => false, 'errors' => $checked['errors']];
        }
        $clean = $checked['clean'];
        try {
            if ($entity === 'movement') {
                $this->farm->recordMovement($clean['animal_id'], $clean['movement_type'], $clean['quantity'], $clean['movement_date'], $clean['note'], $userId);
            } else {
                $this->farm->saveEntity($entity, $id, $clean);
            }
        } catch (RuleException $exception) {
            return ['success' => false, 'error' => $exception->getMessage()];
        } catch (mysqli_sql_exception $exception) {
            if ((int) $exception->getCode() === 1062) {
                return ['success' => false, 'error' => 'A record with these details already exists.'];
            }
            throw $exception;
        }
        return ['success' => true];
    }

    public function deleteEntity($entity, $id)
    {
        if (!$this->farm->entityExists($entity)) {
            return ['success' => false, 'error' => 'Unknown record type.'];
        }
        if (!$this->farm->deleteEntity($entity, $id)) {
            return ['success' => false, 'error' => 'This record is linked to other records and cannot be deleted.'];
        }
        return ['success' => true];
    }

    public function getDashboard()
    {
        return [
            'animals' => $this->farm->getTotalAnimals(),
            'open_sick' => $this->farm->getOpenSickCount(),
            'vaccinations' => $this->farm->getVaccinationsDueBy(date('Y-m-d', strtotime('+7 days'))),
            'tasks' => $this->farm->getTasksDueBy(date('Y-m-d')),
        ];
    }
}
