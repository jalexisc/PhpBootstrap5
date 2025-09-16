<?php

namespace PhpBootstrap5;

class Alert extends Component
{
    protected string $tag = 'div';

    public function __construct(string $content, string $style = 'primary', bool $dismissible = false, array $attributes = [])
    {
        parent::__construct($attributes);
        $this->addClass('alert');
        $this->setStyle($style);
        $this->setAttribute('role', 'alert');

        if ($dismissible) {
            $this->addClass('alert-dismissible');
            $this->addClass('fade');
            $this->addClass('show');
            $closeButton = new Button('', 'close');
            $closeButton->setAttribute('data-bs-dismiss', 'alert');
            $closeButton->setAttribute('aria-label', 'Close');
            $content .= $closeButton;
        }

        $this->setContent($content);
    }

    public function setStyle(string $style): self
    {
        $this->addClass("alert-$style");
        return $this;
    }
}
