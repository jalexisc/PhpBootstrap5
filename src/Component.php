<?php

namespace PhpBootstrap5;

class Component
{
    protected string $tag = '';
    protected array $attributes = [];
    protected array $classes = [];
    protected string $content = '';

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
    }

    public function setTag(string $tag): self
    {
        $this->tag = $tag;
        return $this;
    }

    public function setAttribute(string $name, string $value): self
    {
        $this->attributes[$name] = $value;
        return $this;
    }

    public function addClass(string $class): self
    {
        if (!in_array($class, $this->classes)) {
            $this->classes[] = $class;
        }
        return $this;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    protected function renderAttributes(): string
    {
        $result = '';
        $attributes = $this->attributes;
        if (!empty($this->classes)) {
            $attributes['class'] = implode(' ', $this->classes);
        }
        foreach ($attributes as $name => $value) {
            $result .= " $name=\"" . htmlspecialchars($value) . "\"";
        }
        return $result;
    }

    public function render(): string
    {
        if (empty($this->tag)) {
            return $this->content;
        }

        $selfClosingTags = ['img', 'br', 'hr', 'input', 'meta', 'link'];
        if (in_array($this->tag, $selfClosingTags)) {
            return "<{$this->tag}{$this->renderAttributes()}>";
        }

        return "<{$this->tag}{$this->renderAttributes()}>{$this->content}</{$this->tag}>";
    }

    public function __toString(): string
    {
        return $this->render();
    }
}
