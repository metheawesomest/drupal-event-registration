<?php

namespace Drupal\event_registration\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

class EventSettingsForm extends ConfigFormBase {

  protected function getEditableConfigNames() {
    return ['event_registration.settings'];
  }

  public function getFormId() {
    return 'event_registration_settings_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('event_registration.settings');

    $form['event_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Event Name'),
      '#default_value' => $config->get('event_name'),
      '#required' => TRUE,
    ];

    $form['event_date'] = [
      '#type' => 'date',
      '#title' => $this->t('Event Date'),
      '#default_value' => $config->get('event_date'),
      '#required' => TRUE,
    ];

    $form['max_registrations'] = [
      '#type' => 'number',
      '#title' => $this->t('Maximum Registrations'),
      '#default_value' => $config->get('max_registrations'),
      '#required' => TRUE,
    ];

    return parent::buildForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('event_registration.settings')
      ->set('event_name', $form_state->getValue('event_name'))
      ->set('event_date', $form_state->getValue('event_date'))
      ->set('max_registrations', $form_state->getValue('max_registrations'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
