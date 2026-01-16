<?php
// Subsystem: Audio
class AudioComponent {
    private $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function play() {
        echo "Playing audio: {$this->name}\n";
    }
}

// Subsystem: Video
class VideoComponent {
    private $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function play() {
        echo "Playing video: {$this->name}\n";
    }
}

// Facade for Multimedia System
class MultimediaFacade {
    private $audio;
    private $video;

    public function __construct($audioName, $videoName) {
        $this->audio = new AudioComponent($audioName);
        $this->video = new VideoComponent($videoName);
    }

    public function play() {
        $this->audio->play();
        $this->video->play();
    }
}

$multimedia = new MultimediaFacade("Background Music", "Movie");

echo "Starting multimedia playback:\n";
$multimedia->play();
?>