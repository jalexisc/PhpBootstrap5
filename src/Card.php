<?php

namespace PhpBootstrap5;

class Card extends Component
{
    protected string $tag = 'div';
    protected ?Component $header = null;
    protected ?Component $body = null;
    protected ?Component $footer = null;
    protected ?Component $image = null;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->addClass('card');
    }

    public function setHeader(string|Component $content, array $attributes = []): self
    {
        if (is_string($content)) {
            $this->header = new Component($attributes);
            $this->header->setTag('div');
            $this->header->setContent($content);
        } else {
            $this->header = $content;
        }
        $this->header->addClass('card-header');
        return $this;
    }

    public function setBody(string|Component $content, array $attributes = []): self
    {
        if (is_string($content)) {
            $this->body = new Component($attributes);
            $this->body->setTag('div');
            $this->body->setContent($content);
        } else {
            $this->body = $content;
        }
        $this->body->addClass('card-body');
        return $this;
    }

    public function setFooter(string|Component $content, array $attributes = []): self
    {
        if (is_string($content)) {
            $this->footer = new Component($attributes);
            $this->footer->setTag('div');
            $this->footer->setContent($content);
        } else {
            $this->footer = $content;
        }
        $this->footer->addClass('card-footer');
        return $this;
    }

    public function setImage(string $src, string $alt = '', array $attributes = []): self
    {
        $this->image = new Component(array_merge($attributes, ['src' => $src, 'alt' => $alt]));
        $this->image->setTag('img');
        $this->image->addClass('card-img-top');
        return $this;
    }

    public function render(): string
    {
        $content = '';
        if ($this->image) {
            $content .= $this->image->render();
        }
        if ($this->header) {
            $content .= $this->header->render();
        }
        if ($this->body) {
            $content .= $this->body->render();
        }
        if ($this->footer) {
            $content .= $this->footer->render();
        }

        $this->setContent($content);

        return parent::render();
    }
}
