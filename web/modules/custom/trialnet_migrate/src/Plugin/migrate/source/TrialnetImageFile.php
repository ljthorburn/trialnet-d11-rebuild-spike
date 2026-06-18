<?php

namespace Drupal\trialnet_migrate\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;

/**
 * Source plugin for TrialNet image files.
 *
 * @MigrateSource(
 *   id = "trialnet_image_file"
 * )
 */
class TrialnetImageFile extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('file_managed', 'f')
      ->fields('f', [
        'fid',
        'uid',
        'filename',
        'uri',
        'filemime',
        'filesize',
        'status',
        'created',
        'changed',
      ]);

    // Image files only.
    $query->condition('f.filemime', 'image/%', 'LIKE');

    // Exclude generated image style derivatives if any are ever present.
    $query->condition('f.uri', 'public://styles/%', 'NOT LIKE');

    // POC safety limit: migrate one known image first.
    // Remove this condition later to migrate all source images.
    $query->condition('f.fid', 933);

    $query->orderBy('f.fid');

    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow($row) {
    $uri = $row->getSourceProperty('uri');

    // Convert source public:// URI to the local copied source-files path.
    // Example:
    // public://2024-04/example.png
    // becomes:
    // /var/www/html/source-files/2024-04/example.png
    $relative_path = preg_replace('#^public://#', '', $uri);
    $source_full_path = '/var/www/html/source-files/' . $relative_path;

    // Destination URI in the new Drupal 11 site.
    // Keeping these under trialnet-import makes the POC files easy to identify.
    $destination_uri = 'public://trialnet-import/' . $relative_path;

    $row->setSourceProperty('source_full_path', $source_full_path);
    $row->setSourceProperty('destination_uri', $destination_uri);

    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    return [
      'fid' => $this->t('File ID'),
      'uid' => $this->t('User ID'),
      'filename' => $this->t('Filename'),
      'uri' => $this->t('Original file URI'),
      'filemime' => $this->t('File MIME type'),
      'filesize' => $this->t('File size'),
      'status' => $this->t('File status'),
      'created' => $this->t('Created timestamp'),
      'changed' => $this->t('Changed timestamp'),
      'source_full_path' => $this->t('Full local source file path'),
      'destination_uri' => $this->t('Destination Drupal file URI'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    return [
      'fid' => [
        'type' => 'integer',
        'alias' => 'f',
      ],
    ];
  }

}