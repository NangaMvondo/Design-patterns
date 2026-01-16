<?php

// Implementor Interface
interface OSImplementor {
    public function start();
    public function shutdown();
}

// Concrete Implementor for Windows
class WindowsOS implements OSImplementor {
    public function start() {
        echo "Starting Windows OS...\n";
    }

    public function shutdown() {
        echo "Shutting down Windows OS...\n";
    }
}

// Concrete Implementor for Linux
class LinuxOS implements OSImplementor {
    public function start() {
        echo "Starting Linux OS...\n";
    }

    public function shutdown() {
        echo "Shutting down Linux OS...\n";
    }
}

// Abstraction
abstract class Application {
    protected $os;

    public function __construct(OSImplementor $os) {
        $this->os = $os;
    }

    abstract public function run();
    abstract public function close();
}

// Refined Abstraction
class CrossPlatformApp extends Application {
    public function run() {
        echo "Running application on ";
        $this->os->start();
    }

    public function close() {
        echo "Closing application on ";
        $this->os->shutdown();
    }
}

// Client code
$windowsApp = new CrossPlatformApp(new WindowsOS());
$windowsApp->run();
$windowsApp->close();

$linuxApp = new CrossPlatformApp(new LinuxOS());
$linuxApp->run();
$linuxApp->close();

?>
