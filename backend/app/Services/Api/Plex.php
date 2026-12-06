<?php

namespace App\Services\Api;

use App\Enums\MediaTypeEnum;

class Plex extends Api
{

  /**
   * @inheritDoc
   */
  protected function abortRequest()
  {
    return !in_array($this->data['Metadata']['type'], ['episode', 'show', 'movie']);
  }

  /**
   * @inheritDoc
   */
  protected function getType(): string
  {
    $type = $this->data['Metadata']['type'];

    return in_array($type, ['episode', 'show']) ? MediaTypeEnum::TV->value : MediaTypeEnum::MOVIE->value;
  }

  /**
   * @inheritDoc
   */
  protected function getTitle()
  {
    return $this->data['Metadata']['grandparentTitle'] ?? $this->data['Metadata']['title'];
  }

  /**
   * @inheritDoc
   */
  protected function shouldRateItem()
  {
    $type = $this->data['Metadata']['type'];

    // Flox has no ratings for seasons or episodes.
    return in_array($type, ['show', 'movie']) && $this->data['event'] === 'media.rate';
  }

  /**
   * @inheritDoc
   */
  protected function getRating()
  {
    $rating = $this->data['Metadata']['userRating'];

    if ($rating > 7) {
      return 1;
    }

    if ($rating > 4) {
      return 2;
    }

    return 3;
  }

  /**
   * @inheritDoc
   */
  protected function shouldEpisodeMarkedAsSeen()
  {
    return in_array($this->data['event'], ['media.scrobble', 'media.stop']) && $this->getType() === 'tv';
  }

  /**
   * @inheritDoc
   */
  protected function getEpisodeNumber()
  {
    return $this->data['Metadata']['index'] ?? null;
  }

  /**
   * @inheritDoc
   */
  protected function getSeasonNumber()
  {
    return $this->data['Metadata']['parentIndex'] ?? null;
  }

  protected function getTmdbId(): ?int
  {
    return $this->getGuidId('tmdb') ?
        (int) $this->getGuidId('tmdb') : null;
  }

  protected function getImdbId(): ?string
  {
    return $this->getGuidId('imdb');
  }

  private function getGuidId(string $provider): ?string
  {
    $prefix = $provider . '://';
    $filteredGuid = array_filter($this->data['Metadata']['Guid'], function($guid) use ($prefix) {
      return strpos($guid['id'], $prefix) === 0;
    });
    if(count($filteredGuid) !== 1) {
        return null;
    }
    $guid = array_pop($filteredGuid);
    return str_replace($prefix, '', $guid['id']);
  }
}
