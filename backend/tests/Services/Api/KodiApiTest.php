<?php

namespace Tests\Services\Api;

use App\Enums\StatusEnum;
use App\Services\Api\Kodi;
use Symfony\Component\HttpFoundation\Response;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Tests\Traits\Fixtures;

class KodiApiTest extends TestCase implements ApiTestInterface
{
  use Fixtures;

  const API_URI = 'api/kodi';

  private ApiTestBase $apiTestBase;

  public function setUp(): void
  {
    parent::setUp();

    $this->apiTestBase = new ApiTestBase('test');

    $this->apiTestBase->apiClass = Kodi::class;

    $this->apiTestBase->setUp();
  }

  #[Test]
  public function it_should_abort_the_request()
  {
    $this->apiTestBase->it_should_abort_the_request('kodi/abort.json');
  }

  #[Test]
  public function it_should_create_a_new_movie()
  {
    $this->apiTestBase->it_should_create_a_new_movie('kodi/movie.json');
  }

  #[Test]
  public function it_should_create_a_new_movie_from_imdb_id()
  {
    $fixture = $this->apiFixtures('kodi/movie.json');
    $fixture['ids']['tmdbId'] = null;
    $this->apiTestBase->it_should_create_a_new_movie_from_imdb_id($fixture);
  }

  #[Test]
  public function it_should_not_create_a_new_movie_if_it_exists()
  {
    $this->apiTestBase->it_should_not_create_a_new_movie_if_it_exists('kodi/movie.json');
  }

  #[Test]
  public function it_should_create_a_new_tv_show()
  {
    $this->apiTestBase->it_should_create_a_new_tv_show('kodi/tv.json');
  }

  #[Test]
  public function it_should_create_a_new_tv_show_from_imdb_id()
  {
    $fixture = $this->apiFixtures('kodi/tv.json');
    $fixture['ids']['tmdbId'] = null;
    $this->apiTestBase->it_should_create_a_new_tv_show_from_imdb_id($fixture);
  }

  #[Test]
  public function it_should_not_create_a_new_tv_show_if_it_exists()
  {
    $this->apiTestBase->it_should_not_create_a_new_tv_show_if_it_exists('kodi/tv.json');
  }

  #[Test]
  public function it_should_rate_a_movie()
  {
    // @info Not implemented
    $this->apiTestBase->it_should_rate_a_movie('kodi/movie_rating.json', 1);
  }

  #[Test]
  public function it_should_rate_a_tv_show()
  {
    // @info Not implemented
    $this->apiTestBase->it_should_rate_a_tv_show('kodi/tv_rating.json', 1);
  }

  #[Test]
  public function it_should_mark_an_episode_as_seen()
  {
    $this->apiTestBase->it_should_mark_an_episode_as_seen('kodi/episode_seen.json');
  }

  #[Test]
  public function it_should_updated_item_user_updated_at()
  {
    $this->apiTestBase->it_should_updated_item_user_updated_at('kodi/episode_seen.json');
  }

  #[Test]
  public function it_should_add_a_item_user_to_existing_item()
  {
    $this->apiTestBase->it_should_add_a_item_user_to_existing_item('kodi/episode_seen.json');
  }

  #[Test]
  public function add_a_movie_from_api() {
      $fixture = 'kodi/movie.json';
      $this->apiTestBase->add_a_movie_from_api($fixture, self::API_URI, $this->getPayload($this->apiFixtures($fixture)));
  }

  #[Test]
  public function add_a_movie_from_api_with_imdbid_only() {
      $fixture = 'kodi/movie.json';
      $payload = $this->getPayload($this->apiFixtures($fixture));
      $payload['ids'] = ["imdbId" => $payload['ids']['imdbId']];
      $this->apiTestBase->add_a_movie_from_api_with_imdbid_only($fixture, self::API_URI, $payload);
  }

  #[Test]
  public function add_a_movie_from_api_with_tmdbid_only() {
      $fixture = 'kodi/movie.json';
      $payload = $this->getPayload($this->apiFixtures($fixture));
      $payload['ids'] = ["tmdbId" => $payload['ids']['tmdbId']];
      $this->apiTestBase->add_a_movie_from_api($fixture, self::API_URI, $payload);
  }

  #[Test]
  public function mark_episode_seen_multiple_times_from_api() {
      $fixture = 'kodi/episode_seen.json';
      $this->apiTestBase->mark_episode_seen_multiple_times_from_api($fixture, self::API_URI, $this->getPayload($this->apiFixtures($fixture)));
  }

  protected function getPayload(array $payload): array
  {
      return [
        'token' => $this->apiTestBase->user->api_key,
      ] + $payload;
  }
}
