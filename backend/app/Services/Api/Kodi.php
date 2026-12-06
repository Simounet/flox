<?php

namespace App\Services\Api;

use App\Enums\MediaTypeEnum;

class Kodi extends Api
{

  /**
   * @inheritDoc
   */
  protected function abortRequest()
  {
    return !in_array($this->data['mediaType'], ['tv', 'movie']);
  }

  /**
   * @inheritDoc
   */
  protected function getType(): string
  {
    $type = $this->data['mediaType'];

    return in_array($type, ['tv']) ? MediaTypeEnum::TV->value : MediaTypeEnum::MOVIE->value;
  }

  /**
   * @inheritDoc
   */
  protected function getTitle(): string|false
  {
    return $this->data['title'];
  }

  /**
   * @inheritDoc
   */
  protected function shouldRateItem()
  {
    // @todo not implemented in Flox addon for Kodi yet
    return false;
  }

  /**
   * @inheritDoc
   */
  protected function getRating()
  {
    // @todo not implemented in Flox addon for Kodi yet
    return 0;
  }

  /**
   * @inheritDoc
   */
  protected function shouldEpisodeMarkedAsSeen()
  {
    return $this->data['mediaType'] === 'tv';
  }

  /**
   * @inheritDoc
   */
  protected function getEpisodeNumber()
  {
    return $this->data['episodeNumber'] ?? null;
  }

  /**
   * @inheritDoc
   */
  protected function getSeasonNumber()
  {
    return $this->data['seasonNumber'] ?? null;
  }

  protected function getTmdbId(): ?int
  {
    return $this->data['ids']['tmdbId'] ?? null;
  }

  protected function getImdbId(): ?string
  {
    return $this->data['ids']['imdbId'] ?? null;
  }
}
