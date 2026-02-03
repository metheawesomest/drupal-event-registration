<?php

namespace Drupal\event_registration\Controller;

use Drupal\Core\Controller\ControllerBase;

class EventRegistrationController extends ControllerBase {

  public function content() {
    return [
      '#markup' => '<h1>Event Registration works 🎉</h1>',
    ];
  }

}
