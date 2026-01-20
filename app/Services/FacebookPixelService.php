<?php

namespace App\Services;


use App\Models\FbTrackViewContent;
use FacebookAds\Api;
use FacebookAds\Object\ServerSide\ActionSource;
use FacebookAds\Object\ServerSide\Event;
use FacebookAds\Object\ServerSide\EventRequest;


class FacebookPixelService
{
    protected $accessToken;
    protected $pixelId;

    public function __construct()
    {
        $this->accessToken = config('facebookPixel.FACEBOOK_ACCESS_TOKEN');
        $this->pixelId = config('facebookPixel.FACEBOOK_PIXEL_ID');
        Api::init(null, null, $this->accessToken);
    }

    public static function eventTrigger($userData, $customData, $eventId, $eventName, $current_url = null)
    {
        $_this = new self();

        if (!basicControl()->facebook_pixel) {
            return null;
        }

        $event = (new Event())
            ->setEventName($eventName)
            ->setEventId($eventId)
            ->setEventTime(time())
            ->setUserData($userData)
            ->setCustomData($customData)
            ->setActionSource(ActionSource::WEBSITE)
            ->setEventSourceUrl($current_url);

        $events = array();
        array_push($events, $event);

        $request = (new EventRequest($_this->pixelId))
            ->setEvents($events);

        $response = $request->execute();

        if ($response){
            FbTrackViewContent::create([
                'user_id' => auth()->user()->id ?? null,
                'client_ip_address' => $userData['client_ip_address'],
                'client_user_agent' => $userData['client_user_agent'],
                'fbtrace_id' => $response->getFbtraceId(),
                'fbc' => $userData['fbc'],
                'fbp' => $userData['fbp'],
                'event_id' => $eventId,
                'event_name' => $eventName,
            ]);
        }
        return $response;
    }

}
