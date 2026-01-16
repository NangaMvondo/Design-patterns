<?php
/**
 * State Design Pattern Example in PHP
 * Demonstrates changing object behavior based on its internal state.
 */

/**
 * State Interface
 * Defines the methods that all concrete states must implement.
 */
interface State {
    public function publish(Document $doc): void;
    public function reject(Document $doc): void;
}

/**
 * Concrete State: Draft
 */
class DraftState implements State {
    public function publish(Document $doc): void {
        echo "Document moved to Moderation.\n";
        $doc->setState(new ModerationState());
    }

    public function reject(Document $doc): void {
        echo "Draft rejected — remains in Draft.\n";
    }
}

/**
 * Concrete State: Moderation
 */
class ModerationState implements State {
    public function publish(Document $doc): void {
        echo "Document published successfully.\n";
        $doc->setState(new PublishedState());
    }

    public function reject(Document $doc): void {
        echo "Document rejected — back to Draft.\n";
        $doc->setState(new DraftState());
    }
}

/**
 * Concrete State: Published
 */
class PublishedState implements State {
    public function publish(Document $doc): void {
        echo "Document is already published.\n";
    }

    public function reject(Document $doc): void {
        echo "Cannot reject a published document.\n";
    }
}

/**
 * Context Class: Document
 * Maintains a reference to the current state and delegates behavior to it.
 */
class Document {
    private State $state;

    public function __construct() {
        // Initial state is Draft
        $this->state = new DraftState();
    }

    public function setState(State $state): void {
        $this->state = $state;
    }

    public function publish(): void {
        $this->state->publish($this);
    }

    public function reject(): void {
        $this->state->reject($this);
    }
}

// --------------------
// Example Usage
// --------------------
$doc = new Document();

$doc->publish(); // Draft -> Moderation
$doc->publish(); // Moderation -> Published
$doc->reject();  // Cannot reject published
$doc->publish(); // Already published

