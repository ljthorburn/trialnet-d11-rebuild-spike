<?php

namespace Drupal\trialnet_migrate\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;

/**
 * Source plugin for TrialNet Page nodes.
 *
 * @MigrateSource(
 *   id = "trialnet_page"
 * )
 */
class TrialnetPage extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('node_field_data', 'n')
      ->fields('n', [
        'nid',
        'vid',
        'langcode',
        'title',
        'status',
        'created',
        'changed',
      ]);

    $query->leftJoin('node__body', 'b', 'b.entity_id = n.nid AND b.langcode = n.langcode');
    $query->fields('b', [
      'body_value',
      'body_summary',
      'body_format',
    ]);

    $query->leftJoin('node__field_teaser_title', 't', 't.entity_id = n.nid AND t.langcode = n.langcode');
    $query->addField('t', 'field_teaser_title_value');

    $query->leftJoin('node__field_teaser_summary', 's', 's.entity_id = n.nid AND s.langcode = n.langcode');
    $query->addField('s', 'field_teaser_summary_value');

    $query->leftJoin('node__field_teaser_more_link_', 'm', 'm.entity_id = n.nid AND m.langcode = n.langcode');
    $query->addField('m', 'field_teaser_more_link__value');

    $query->condition('n.type', 'page');

    // Default to English for the first POC migration.
    $langcode = $this->configuration['langcode'] ?? 'en';
    $query->condition('n.langcode', $langcode);

    $query->orderBy('n.nid');

    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    return [
      'nid' => $this->t('Node ID'),
      'vid' => $this->t('Revision ID'),
      'langcode' => $this->t('Language code'),
      'title' => $this->t('Title'),
      'status' => $this->t('Published status'),
      'created' => $this->t('Created timestamp'),
      'changed' => $this->t('Changed timestamp'),
      'body_value' => $this->t('Body value'),
      'body_summary' => $this->t('Body summary'),
      'body_format' => $this->t('Body text format'),
      'field_teaser_title_value' => $this->t('Teaser title'),
      'field_teaser_summary_value' => $this->t('Teaser summary'),
      'field_teaser_more_link__value' => $this->t('Teaser more link text'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    return [
      'nid' => [
        'type' => 'integer',
        'alias' => 'n',
      ],
    ];
  }

}