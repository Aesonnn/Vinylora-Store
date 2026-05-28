<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vinyl;
use App\Models\Track;
use Illuminate\Support\Facades\Http;

class VinylSeeder extends Seeder
{

    public function run()
    {
        $vinyls = [
            
            ['release_id' => '37273125'],
            ['release_id' => '37098792'],
            ['release_id' => '37091274'],
            ['release_id' => '27712557'],
            ['release_id' => '37031988'],
            ['release_id' => '36953691'],
            ['release_id' => '37038732'],
            ['release_id' => '4199190'],
            ['release_id' => '37097478'],
            ['release_id' => '4210611'],
            ['release_id' => '37098960'],
            ['release_id' => '37098891'],
            ['release_id' => '37098591'],
            ['release_id' => '37101426'],
            ['release_id' => '37099584'],
            ['release_id' => '37104051'],
            ['release_id' => '4203516'],
            ['release_id' => '4211844'],
            ['release_id' => '4208898'],
            ['release_id' => '37104195'],
            ['release_id' => '37107819'],
            ['release_id' => '4199952'],
            ['release_id' => '4203084'],
            ['release_id' => '4226118'],
            ['release_id' => '4232181'],
            ['release_id' => '4211943'],
            ['release_id' => '37100730'],
            ['release_id' => '4204971'], 
        ];

        foreach ($vinyls as $vinylData) {

            if (Vinyl::where('release_id', $vinylData['release_id'])->exists()){
                continue; // checks if vinyl already exists. If so, skips to the next one
            }
            
            $getInfo = $this->getVinylInfo($vinylData['release_id']);
            $vinylData['artist'] = $getInfo['artist'];
            $vinylData['title'] = $getInfo['title'];
            $vinylData['genre'] = $getInfo['genre'];
            $vinylData['style'] = $getInfo['style'];
            $vinylData['year'] = $getInfo['year'];
            $vinylData['label'] = $getInfo['label'];
            $vinylData['barcode'] = $getInfo['barcode'];
            $vinylData['format'] = $getInfo['format'];
            $vinylData['feat'] = $getInfo['feat'];
            $vinylData['tracks'] = $getInfo['tracks'];
            $vinylData['cover'] = $getInfo['primary'];
            $vinylData['secondary_cover'] = $getInfo['secondary'];
            

            // creates all added vinyls
            $vinyl = Vinyl::create([
                'title' => $vinylData['title'] ?? 'Unknown Title',
                'artist' => $vinylData['artist'] ?? 'Unknown Artist',
                'genre' => $vinylData['genre'] ?? 'Unknown',
                'style' => $vinylData['style'] ?? 'Unknown',
                'year' => isset($vinylData['year']) ? (string) $vinylData['year'] : '',
                'label' => $vinylData['label'] ?? 'Unknown',
                'barcode' => $vinylData['barcode'] ?? '',
                'release_id' => $vinylData['release_id'],
                'cover' => $vinylData['cover'] ?? '',
                'secondary_cover' => $vinylData['secondary_cover'] ?? json_encode([]),
                'format' => $vinylData['format'] ?? '',
                'feat' => $vinylData['feat'] ?? 'None',
                'spotify_link' => '',
                'itunes_link' => '',

            ]);

            // adds tracks to each vinyl
            $vinyl->tracks()->createMany($vinylData['tracks']);
            sleep(0.2);
        }
    }

    private function getVinylInfo($releaseId){
        
        $response = Http::get("https://api.discogs.com/releases/{$releaseId}");

        if ($response->successful()) {
            $result = $response->json();

            // barcode (scanned)
            $barcode = null;
            if (!empty($result['identifiers'])) {
                foreach ($result['identifiers'] as $identifier) {
                    if ($identifier['type'] === 'Barcode') {
                        $barcode = str_replace(' ', '', $identifier['value']);
                        break;
                    }
                }
            }

            // vinyl format
            $formats_arr = [];
            if (!empty($result['formats'])) {
                foreach ($result['formats'] as $formats) {
                    if ($formats['name'] === 'Vinyl') {
                        $formatString = $formats['qty'] . ' ' . implode(', ', $formats['descriptions']);
                        if (!empty($formats['text'])) {
                            $formatString .= ', ' . $formats['text'];
                        }
                        $formats_arr[] = $formatString;
                    }
                }
            }
            $format = implode("\n", $formats_arr);
    

            // tracklist and featuring artists
            $tracks = [];
            $featuringArtists = [];
            // if main artist is included in tracklist artists, remove it
            $mainArtist = !empty($result['artists'][0]['name']) ? preg_replace('/\s*\(\d+\)$/', '', $result['artists'][0]['name']) : '';

            if (!empty($result['tracklist'])) {
                foreach ($result['tracklist'] as $track) {
                    if (!empty($track['artists'])) {
                        foreach ($track['artists'] as $artist) {
                            // some vinyls stores artists with parenthesis and number
                            // $cleanName needed to remove parenthesis after artist name
                            $cleanName = preg_replace('/\s*\(\d+\)$/', '', $artist['name']); 
                            if ($cleanName !== $mainArtist) { 
                                $featuringArtists[] = $cleanName;
                            }
                        }
                    }
                    
                    if (!empty($track['extraartists'])) {
                        foreach ($track['extraartists'] as $extraArtist) {
                            if (isset($extraArtist['role']) && stripos($extraArtist['role'], 'Featuring') === 0) {
                                $cleanName = preg_replace('/\s*\(\d+\)$/', '', $extraArtist['name']);
                                if ($cleanName !== $mainArtist) { 
                                    $featuringArtists[] = $cleanName;
                                }
                            }
                        }
                    }

                    $tracks[] = [
                        'title' => $track['title'],
                        'position' => $track['position'] ?? null,
                        'track_number' => count($tracks) + 1,
                    ];
                }
            }

            $result = $response->json();
            $primaryImage = null;
            $secondaryImages = [];

            if (isset($result['images'])) {
                foreach ($result['images'] as $image) {
                    if ($image['type'] === 'primary' && !$primaryImage) {
                        $primaryImage = $image['uri'];
                    } elseif ($image['type'] === 'secondary') {
                        $secondaryImages[] = $image['uri'];
                    }
                }
                if (!$primaryImage && !empty($secondaryImages)) {
                    $primaryImage = array_shift($secondaryImages);
                }
            }

            // remove duplicate featuring artists
            $featuringArtists = array_unique($featuringArtists);
            $feat = !empty($featuringArtists) ? implode(', ', $featuringArtists) : 'None';

            return [
                'artist' => preg_replace('/\s*\(\d+\)$/', '', $result['artists'][0]['name']) ?? 'Unknown Artist',
                'title' => $result['title'] ?? 'Unknown Title',
                'genre' => implode(', ', $result['genres'] ?? []),
                'style' => implode(', ', $result['styles'] ?? []),
                'year' => $result['year'] ?? null,
                'label' => implode(', ', array_column($result['labels'], 'name') ?? []),
                'barcode' => $barcode,
                'format' => $format,
                'feat' => $feat,
                'tracks' => $tracks, 
                'primary' => $primaryImage,
                'secondary' => json_encode($secondaryImages),
            ];
        }

        return [
            'artist' => 'Unknown Artist',
            'title' => 'Unknown Title',
            'genre' => 'Unknown',
            'style' => 'Unknown',
            'year' => 'Unknown year',
            'label' => 'Unknown',
            'barcode' => null,
            'format' => null,
            'feat' => 'None',
            'tracks' => [],
            'primary' => null,
            'secondary' => json_encode([]),
        ];
    }
}
