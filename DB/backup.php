<?php
include "DBConn.php";

class DatabaseBackup {
    private $dbHost = 'kapitann3mo.ru';
    private $dbPort = '5432';
    private $dbName = 'osinenko_sequencer';
    private $dbUser = 'osinenko_valeriy';
    private $dbPass = 'e2cBnpau4t0VctU6v9l5eE';
    private $backupDir = "../Sequencer/Backups/";
    
    public function __construct() {
        if (!is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0755, true);
        }
    
        try {
            $this->pdo = new PDO(
                "pgsql:host={$this->dbHost};port={$this->dbPort};dbname={$this->dbName}",
                $this->dbUser,
                $this->dbPass
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->log("Подключение к базе данных успешно");
        } catch (PDOException $e) {
            $this->log("Ошибка подключения к БД: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Создание резервной копии
     */
    public function createBackup() {
        try {
            $timestamp = date('Y-m-d_H-i-s');
            $filename = "sequencer_backup_{$timestamp}.sql";
            $filepath = $this->backupDir . $filename;
            
            $backupContent = $this->generateBackupContent();
            
            // Сохраняем в файл
            file_put_contents($filepath, $backupContent);
            
            $fileSize = filesize($filepath);
            $this->log("Резервная копия создана: {$filename} ({$fileSize} байт)");
            
            // Очищаем старые бэкапы
            $this->cleanOldBackups();
            
            return [
                'success' => true,
                'filename' => $filename,
                'filepath' => $filepath,
                'size' => $fileSize
            ];
            
        } catch (Exception $e) {
            $errorMsg = "Ошибка создания резервной копии: " . $e->getMessage();
            $this->log($errorMsg);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    

    private function generateBackupContent() {
        $content = "-- PostgreSQL Backup\n";
        $content .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $content .= "-- Database: {$this->dbName}\n\n";
        
        $tables = $this->getAllTables();
        
        foreach ($tables as $table) {
            $content .= $this->backupTable($table);
        }
        
        return $content;
    }
    
    private function getAllTables() {
        $query = "SELECT table_name 
                  FROM information_schema.tables 
                  WHERE table_schema = 'public' 
                  AND table_type = 'BASE TABLE' 
                  ORDER BY table_name";
        
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    

    private function backupTable($tableName) {
        $content = "\n-- Table: {$tableName}\n";
        
        $content .= $this->getTableStructure($tableName);
        
        $content .= $this->getTableData($tableName);
        
        return $content;
    }
    
    private function getTableStructure($tableName) {
        $query = "SELECT column_name, data_type, is_nullable, column_default
                  FROM information_schema.columns 
                  WHERE table_name = :table_name 
                  ORDER BY ordinal_position";
        
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':table_name', $tableName);
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $sql = "CREATE TABLE {$tableName} (\n";
        $columnDefinitions = [];
        
        foreach ($columns as $column) {
            $def = "    {$column['column_name']} {$column['data_type']}";
            
            if ($column['is_nullable'] === 'NO') {
                $def .= " NOT NULL";
            }
            
            if ($column['column_default'] !== null) {
                $def .= " DEFAULT {$column['column_default']}";
            }
            
            $columnDefinitions[] = $def;
        }
        
        $sql .= implode(",\n", $columnDefinitions);
        $sql .= "\n);\n\n";
        
        return $sql;
    }
    
    private function getTableData($tableName) {
        $query = "SELECT * FROM {$tableName}";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($rows)) {
            return "-- No data in table {$tableName}\n";
        }
        
        $content = "-- Data for table: {$tableName}\n";
        
        $columns = array_keys($rows[0]);
        $columnList = implode(', ', $columns);
        
        foreach ($rows as $row) {
            $values = [];
            foreach ($row as $value) {
                if ($value === null) {
                    $values[] = 'NULL';
                } else {
                    $escapedValue = str_replace("'", "''", $value);
                    $values[] = "'{$escapedValue}'";
                }
            }
            $valueList = implode(', ', $values);
            $content .= "INSERT INTO {$tableName} ({$columnList}) VALUES ({$valueList});\n";
        }
        
        $content .= "\n";
        return $content;
    }
    
    public function createProjectBackup() {
        try {
            $timestamp = date('Y-m-d_H-i-s');
            $filename = "project_backup_{$timestamp}.sql";
            $filepath = $this->backupDir . $filename;
            
            $content = $this->generateProjectBackupContent();
            
            file_put_contents($filepath, $content);
            
            $fileSize = filesize($filepath);
            $this->log("Project backup created: {$filename} ({$fileSize} bytes)");
            
            $this->cleanOldBackups();
            
            return [
                'success' => true,
                'filename' => $filename,
                'filepath' => $filepath,
                'size' => $fileSize
            ];
            
        } catch (Exception $e) {
            $errorMsg = "Project backup error: " . $e->getMessage();
            $this->log($errorMsg);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    private function generateProjectBackupContent() {
        $content = "-- Sequencer Project Backup\n";
        $content .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $content .= "-- Database: {$this->dbName}\n\n";
        
        $projectTables = ['users', 'patterns', 'comments', 'user_reactions', 'default_patterns'];
        
        foreach ($projectTables as $table) {
            if ($this->tableExists($table)) {
                $content .= $this->backupTable($table);
            }
        }
        
        return $content;
    }
    
    private function tableExists($tableName) {
        $query = "SELECT EXISTS (
            SELECT FROM information_schema.tables 
            WHERE table_schema = 'public' 
            AND table_name = :table_name
        )";
        
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':table_name', $tableName);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
    
    public function restoreBackup($filename) {
        try {
            $filepath = $this->backupDir . $filename;
            
            if (!file_exists($filepath)) {
                throw new Exception("Backup file not found: {$filename}");
            }
            
            $sql = file_get_contents($filepath);
            
            // Выполняем SQL по строкам
            $queries = array_filter(array_map('trim', explode(';', $sql)));
            
            $this->pdo->beginTransaction();
            
            foreach ($queries as $query) {
                if (!empty($query) && strpos($query, '--') !== 0) {
                    $stmt = $this->pdo->prepare($query);
                    $stmt->execute();
                }
            }
            
            $this->pdo->commit();
            $this->log("Database restored from: {$filename}");
            
            return ['success' => true];
            
        } catch (Exception $e) {
            $this->pdo->rollBack();
            $this->log("Restore error: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    private function cleanOldBackups($keep = 10) {
        $files = glob($this->backupDir . "*.sql");
        
        usort($files, function($a, $b) {
            return filemtime($b) - filemtime($a);
        });
        
        if (count($files) > $keep) {
            for ($i = $keep; $i < count($files); $i++) {
                unlink($files[$i]);
                $this->log("Deleted old backup: " . basename($files[$i]));
            }
        }
    }
    
    public function getBackupList() {
        $files = glob($this->backupDir . "*.sql");
        
        $backups = [];
        foreach ($files as $file) {
            $backups[] = [
                'filename' => basename($file),
                'size' => filesize($file),
                'created' => date('Y-m-d H:i:s', filemtime($file)),
                'path' => $file
            ];
        }
        
        usort($backups, function($a, $b) {
            return strtotime($b['created']) - strtotime($a['created']);
        });
        
        return $backups;
    }
    
    private function log($message) {
        $logFile = $this->backupDir . 'backup.log';
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[{$timestamp}] {$message}\n";
        
        file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
        echo "<script>console.log('" . $logMessage . "' );</script>";
    }
    
    public function getBackupDir() {
        return $this->backupDir;
    }
}

if (php_sapi_name() === 'cli') {
    $backup = new SimpleDatabaseBackup();
    
    if (isset($argv[1]) && $argv[1] === 'restore' && isset($argv[2])) {
        $result = $backup->restoreBackup($argv[2]);
    } elseif (isset($argv[1]) && $argv[1] === 'project') {
        $result = $backup->createProjectBackup();
    } else {
        $result = $backup->createBackup();
    }
    
    print_r($result);
}
