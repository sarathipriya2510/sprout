<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%table_renewal_exam_dynamic}}`.
 */
class m250313_045523_create_table_renewal_exam_dynamic_table extends Migration
{
   /**
     * {@inheritdoc}
     */
    private $dbManagement;
    public function init()
  {
      parent::init();
      // Use 'db2' for table creation and schema synchronization
      $this->db = Yii::$app->db; // Set for this migration context
      $this->dbManagement = Yii::$app->db2; // Store connection to 'eazwork_management'
  }
 public function safeUp()
  {
       // $tableSuffix = '_project'; // Suffix for dynamic project tables

  // Retrieve the base tables from the dynamic_basic_tables table
  $baseTables = (new \yii\db\Query())
      ->select(['name']) // Adjust this based on the actual field name in dynamic_basic_tables
      ->from('dynamic_basic_tables') // Ensure this points to the correct table
      ->createCommand($this->dbManagement) // Use the dbManagement connection
      ->queryColumn(); // This will return an array of base table names

  // Iterate over the retrieved base tables
  foreach ($baseTables as $baseTable) {
      // Retrieve the codes from the customer table directly from the eazwork_management database
      $codes = (new \yii\db\Query())
          ->select(['code'])
          ->from('customer') // Adjust the table name if needed
          ->createCommand($this->dbManagement) // Use the dbManagement connection
          ->queryColumn(); // This will return an array of codes

      // Get the base table schema
      $baseSchema = $this->db->schema->getTableSchema($baseTable);

      if ($baseSchema === null) {
          echo "Base table '{$baseTable}' does not exist.\n";
          continue; // Skip to the next base table if it doesn't exist
      }

      // Iterate over the retrieved codes to create or sync dynamic tables
      foreach ($codes as $code) {
          // Construct the table name
         // $tableName = "{$code}{$tableSuffix}";
           $tableName = "{$code}_{$baseTable}";

          // Check if the dynamic table already exists
          $tableSchema = $this->db->schema->getTableSchema($tableName);

          if ($tableSchema === null) {
              // Create the table if it doesn't exist, using the columns from the base table
              $this->createDynamicTable($tableName, $baseSchema, $baseTable);
              echo "Created table '{$tableName}' based on '{$baseTable}' schema.\n";
          } else {
              // Sync the schema of the dynamic table with the base table
              $this->syncDynamicTableSchema($tableName, $baseSchema, $tableSchema, $baseTable);
              echo "Synced table '{$tableName}' with the updated '{$baseTable}' schema.\n";
          }
      }
  }
}


  /**
   * Creates a dynamic table based on the base schema.
   *
   * @param string $tableName The name of the new table to create.
   * @param \yii\db\TableSchema $baseSchema The schema of the base table.
   */
  private function createDynamicTable($tableName, $baseSchema, $baseTable)
  {
      $columns = $this->getColumnDefinitions($baseSchema);
      $this->createTable($tableName, $columns);
  }

  /**
   * Synchronizes the schema of a dynamic table with the base table.
   *
   * @param string $tableName The name of the dynamic table.
   * @param \yii\db\TableSchema $baseSchema The schema of the base table.
   * @param \yii\db\TableSchema $tableSchema The schema of the dynamic table.
   */
  // private function syncDynamicTableSchema($tableName, $baseSchema, $tableSchema, $baseTable)
  // {
  //     $baseColumns = $baseSchema->columns;
  //     $tableColumns = $tableSchema->columns;

  //     // Iterate through each column in the base schema
  //     foreach ($baseColumns as $columnName => $baseColumnSchema) {
  //         // Check if the column exists in the dynamic table
  //         if (!isset($tableColumns[$columnName])) {
  //             // If the column is missing, add it
  //             $this->addColumn($tableName, $columnName, $this->getColumnType($baseColumnSchema));
  //             echo "Added missing column '{$columnName}' to '{$tableName}'.\n";
  //         } else {
  //             // If the column exists, check for differences and alter the column if needed
  //             $tableColumnSchema = $tableColumns[$columnName];
  //             if ($this->isColumnDifferent($baseColumnSchema, $tableColumnSchema)) {
  //                 $this->alterColumn($tableName, $columnName, $this->getColumnType($baseColumnSchema));
  //                 echo "Updated column '{$columnName}' in '{$tableName}' to match '{$baseTable}'.\n";
  //             }
  //         }
  //     }

  //     // Check for columns in the dynamic table that are not in the base table
  //     foreach ($tableColumns as $columnName => $tableColumnSchema) {
  //         if (!isset($baseColumns[$columnName])) {
  //             // Optionally, you could drop the column or leave it unchanged.
  //             // Uncomment the following line if you want to drop columns not in the base table:
  //             // $this->dropColumn($tableName, $columnName);
  //             echo "Column '{$columnName}' exists in '{$tableName}' but not in '{$baseTable}'. Consider dropping it if needed.\n";
  //         }
  //     }
  // }

  private function syncDynamicTableSchema($tableName, $baseSchema, $tableSchema, $baseTable)
{
  $baseColumns = $baseSchema->columns;
  $tableColumns = $tableSchema->columns;

  // Iterate through each column in the base schema
  foreach ($baseColumns as $columnName => $baseColumnSchema) {
      // Check if the column exists in the dynamic table
      if (!isset($tableColumns[$columnName])) {
          // If the column is missing, add it
          $this->addColumn($tableName, $columnName, $this->getColumnType($baseColumnSchema));
          echo "Added missing column '{$columnName}' to '{$tableName}'.\n";
      } else {
          // If the column exists, check for differences and alter the column if needed
          $tableColumnSchema = $tableColumns[$columnName];
          if ($this->isColumnDifferent($baseColumnSchema, $tableColumnSchema)) {
              $this->alterColumn($tableName, $columnName, $this->getColumnType($baseColumnSchema));
              echo "Updated column '{$columnName}' in '{$tableName}' to match '{$baseTable}'.\n";
          }
      }
  }

  // Check for columns in the dynamic table that are not in the base table
  foreach ($tableColumns as $columnName => $tableColumnSchema) {
      if (!isset($baseColumns[$columnName])) {
          // Drop the column if it does not exist in the base table
          $this->dropColumn($tableName, $columnName);
          echo "Dropped column '{$columnName}' from '{$tableName}' as it does not exist in '{$baseTable}'.\n";
      }
  }
}


  /**
   * Returns the column definitions for a given table schema.
   *
   * @param \yii\db\TableSchema $schema The schema of the table.
   * @return array The column definitions.
   */
  private function getColumnDefinitions($schema)
  {
      $columns = [];
      foreach ($schema->columns as $columnName => $columnSchema) {
          $columns[$columnName] = $this->getColumnType($columnSchema);
      }
      return $columns;
  }

  /**
   * Determines if two columns have different definitions.
   *
   * @param \yii\db\ColumnSchema $baseColumn The column schema from the base table.
   * @param \yii\db\ColumnSchema $tableColumn The column schema from the dynamic table.
   * @return bool True if the columns are different; false otherwise.
   */
  private function isColumnDifferent($baseColumn, $tableColumn)
  {
      return $baseColumn->dbType !== $tableColumn->dbType ||
             $baseColumn->allowNull !== $tableColumn->allowNull ||
             $baseColumn->defaultValue !== $tableColumn->defaultValue ||
             $baseColumn->comment !== $tableColumn->comment;
  }

  /**
   * Gets the column type string for a column schema.
   *
   * @param \yii\db\ColumnSchema $columnSchema The schema of the column.
   * @return string The column type string.
   */
  private function getColumnType($columnSchema)
{
    $type = $columnSchema->dbType;

    // Ensure AUTO_INCREMENT is applied only to primary keys
    if ($columnSchema->isPrimaryKey && strpos($type, 'int') !== false) {
        $type .= ' AUTO_INCREMENT PRIMARY KEY';
    }

    // Ensure TIMESTAMP columns have a default value
    if (strpos($type, 'timestamp') !== false) {
        $type = 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP';
    }

    if (!$columnSchema->allowNull) {
        $type .= ' NOT NULL';
    }

    if ($columnSchema->defaultValue !== null && strpos($type, 'TIMESTAMP') === false) {
        $type .= " DEFAULT '{$columnSchema->defaultValue}'";
    }

    if ($columnSchema->comment) {
        $type .= " COMMENT '{$columnSchema->comment}'";
    }

    return $type;
}

  /**
   * {@inheritdoc}
   */
  public function safeDown()
  {
      echo "m241114_102619_missing_table_fields_v2 cannot be reverted.\n";

      return false;
  }
}
