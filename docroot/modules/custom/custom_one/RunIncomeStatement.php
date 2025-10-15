<?php

namespace Drupal\custom_one;

use Drupal\Core\Database;

class RunIncomeStatement extends RunProcessBase{

  public function run_summations(){
    $db_query = $this->connection->query();
    $results = $db_query->execute()->fetchColumn('total');
    return $results->
  }

}

