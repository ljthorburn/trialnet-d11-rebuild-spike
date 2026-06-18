<?php

namespace Drupal\trialnet_migrate\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;

/**
 * Source plugin for TrialNet Page path aliases.
 *
 * @MigrateSource(
 *   id = "trialnet_page_alias"
 * )
 */
class TrialnetPageAlias extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('path_alias', 'a')
      ->fields('a', [
        'id',
        'path',
        'alias',
        'langcode',
        'status',
      ]);

    $query->innerJoin('node_field_data', 'n', "a.path = CONCAT('/node/', n.nid)");
    $query->addField('n', 'nid', 'source_nid');
    $query->addField('n', 'title', 'source_title');

    $query->condition('n.type', 'page');
    $query->condition('n.langcode', 'en');
    $query->condition('a.langcode', ['en', 'und'], 'IN');

    $query->orderBy('n.nid');

    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    return [
      'id' => $this->t('Path alias ID'),
      'path' => $this->t('Original internal path'),
      'alias' => $this->t('Alias'),
      'langcode' => $this->t('Alias language'),
      'status' => $this->t('Alias status'),
      'source_nid' => $this->t('Source node ID'),
      'source_title' => $this->t('Source node title'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    return [
      'id' => [
        'type' => 'integer',
        'alias' => 'a',
      ],
    ];
  }

}