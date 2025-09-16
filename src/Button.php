<?php

namespace PhpBootstrap5;

class Button extends Component
{
    protected string $tag = 'button';

    public function __construct(string $content, string $style = 'primary', array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setContent($content);
        if ($style === 'close') {
            $this->addClass('btn-close');
        } else {
            $this->addClass('btn');
            $this->setStyle($style);
        }
        $this->setAttribute('type', 'button');
    }

    public function setStyle(string $style): self
    {
        $this->addClass("btn-$style");
        return $this;
    }

    public function setSize(string $size): self
    {
        $this->addClass("btn-$size");
        return $this;
    }

    public function outline(): self
    {
        // Find the btn- style and replace it with btn-outline-
        foreach ($this->classes as $key => $class) {
            if (str_starts_with($class, 'btn-') && !str_starts_with($class, 'btn-outline-') && $class !== 'btn-close') {
                $this->classes[$key] = 'btn-outline-' . substr($class, 4);
            }
        }
        return $this;
    }
}
