<?php

namespace DrupalForm\custom_one;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\FormBase;
use Drupal\custom_one\RunProcessBase;

class DailyForm extends FormBase {
  /**
   * @param array $form
   * @param FormStateInterface $form_state
   * @return void
   */
  public function buildForm(array $form, FormStateInterface $form_state){
    $form['account_number'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Account Number'),
    ];

    $form['entry_date'] = [
      '#type' => 'datetime',
      '#title' => $this->t('Entry Date'),
    ];

    $form['entry_amount'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Amount'),
    ];

    $form['entry_type'] = [
      '#type' => 'select',
      '#title' => $this->t('Entry Type'),
      '#options' => RunProcessBase::ENTRY_TYPE,
    ];

    $form['entry_action'] = [
      '#type' => 'select',
      '#title' => $this->t('Action'),
      '#options' => RunProcessBase::ENTRY_ACTIONS,
    ];
  }

  public function submitForm(array $form, FormStateInterface $form_state){

  }

}
