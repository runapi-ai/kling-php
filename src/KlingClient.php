<?php

declare(strict_types=1);

namespace RunApi\Kling;

use RunApi\Core\BaseClient;
use RunApi\Core\ClientOptions;
use RunApi\Kling\Resources\AiAvatar;
use RunApi\Kling\Resources\EditVideo;
use RunApi\Kling\Resources\ExtendVideo;
use RunApi\Kling\Resources\ImageToVideo;
use RunApi\Kling\Resources\KeyframeToVideo;
use RunApi\Kling\Resources\MotionControl;
use RunApi\Kling\Resources\ReferenceToVideo;
use RunApi\Kling\Resources\TextToImage;
use RunApi\Kling\Resources\TextToVideo;

/**
 * Provides Kling video generation, AI avatar lip-sync, and motion control.
 *
 * Exposes typed model resources plus the universal files and account resources.
 */
final class KlingClient extends BaseClient
{
    /**
     * Text to video operations.
     */
    public readonly TextToVideo $textToVideo;
    public readonly TextToImage $textToImage;
    /**
     * Image to video operations.
     */
    public readonly ImageToVideo $imageToVideo;
    /**
     * Ai avatar operations.
     */
    public readonly AiAvatar $aiAvatar;
    /**
     * Motion control operations.
     */
    public readonly MotionControl $motionControl;
    /** Source-video editing operations. */
    public readonly EditVideo $editVideo;
    public readonly ExtendVideo $extendVideo;
    public readonly KeyframeToVideo $keyframeToVideo;
    public readonly ReferenceToVideo $referenceToVideo;

    /**
     * Create a Kling client with optional API key, base URL, and transport overrides.
     */
    public function __construct(ClientOptions $options = new ClientOptions())
    {
        parent::__construct($options);
        $this->textToImage = new TextToImage($this->http);
        $this->textToVideo = new TextToVideo($this->http);
        $this->imageToVideo = new ImageToVideo($this->http);
        $this->aiAvatar = new AiAvatar($this->http);
        $this->motionControl = new MotionControl($this->http);
        $this->extendVideo = new ExtendVideo($this->http);
        $this->editVideo = new EditVideo($this->http);
        $this->keyframeToVideo = new KeyframeToVideo($this->http);
        $this->referenceToVideo = new ReferenceToVideo($this->http);
    }
}
