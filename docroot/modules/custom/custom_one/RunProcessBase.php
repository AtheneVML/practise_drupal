<?php
declare(strict_types=1);

namespace Drupal\custom_one;

use Drpal\Core\Database;

/**
 * Run process base class.
 */
class RunProcessBase {
  const array ENTRY_ACTIONS = [
    '1' => 'Dr',
    '0' => 'Cr',
  ];

  const array ENTRY_TYPE = [
    '0' => 'Revenue',
    '1' => 'Expense',
    '2' => 'Current Asset',
    '3' => 'Long Term Asset',
    '4' => 'Liability',
    '5' => 'Equity',
  ];

  public function __construct(Database $connection)
  {
    // Constructor logic if needed
    $databse =
  }

  public function static Container($plugin, $container){
     return create new instance ($container->get('@connection'));
  }

  public function processPartner(): int
  {
    // Implementation goes here
    return 0;
  }

  public function processBalanceSheet(): int
  {
    // Implementation goes here
    return 0;
  }

  public function processCashFlow(): int
  {
    // Implementation goes here
    return 0;
  }

  public function processBIncomeStatement(): int
  {
    // Implementation goes here
    return 0;
  }
}
