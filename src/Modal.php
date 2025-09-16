<?php

namespace PhpBootstrap5;

class Modal extends Component
{
    protected string $id;
    protected Component $triggerButton;
    protected ?Component $header = null;
    protected ?Component $body = null;
    protected ?Component $footer = null;

    public function __construct(string $id, string $triggerButtonText, string $triggerButtonStyle = 'primary')
    {
        parent::__construct();
        $this->id = $id;
        $this->tag = 'div';
        $this->addClass('modal');
        $this->addClass('fade');
        $this->setAttribute('id', $id);
        $this->setAttribute('tabindex', '-1');
        $this->setAttribute('aria-labelledby', "{$id}Label");
        $this->setAttribute('aria-hidden', 'true');

        $this->triggerButton = new Button($triggerButtonText, $triggerButtonStyle);
        $this->triggerButton->setAttribute('data-bs-toggle', 'modal');
        $this->triggerButton->setAttribute('data-bs-target', "#{$id}");
    }

    public function setHeader(string|Component $content, array $attributes = []): self
    {
        if (is_string($content)) {
            $title = new Component(['class' => 'modal-title', 'id' => "{$this->id}Label"]);
            $title->setTag('h5');
            $title->setContent($content);

            $closeButton = new Button('', 'close');
            $closeButton->setAttribute('data-bs-dismiss', 'modal');
            $closeButton->setAttribute('aria-label', 'Close');

            $this->header = new Component($attributes);
            $this->header->setTag('div');
            $this->header->setContent($title . $closeButton);

        } else {
            $this->header = $content;
        }
        $this->header->addClass('modal-header');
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
        $this->body->addClass('modal-body');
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
        $this->footer->addClass('modal-footer');
        return $this;
    }

    public function renderTrigger(): string
    {
        return $this->triggerButton->render();
    }

    public function render(): string
    {
        $dialog = new Component(['class' => 'modal-dialog']);
        $dialog->setTag('div');

        $content = new Component(['class' => 'modal-content']);
        $content->setTag('div');

        $modalContent = '';
        if ($this->header) {
            $modalContent .= $this->header->render();
        }
        if ($this->body) {
            $modalContent .= $this->body->render();
        }
        if ($this->footer) {
            $modalContent .= $this->footer->render();
        }
        $content->setContent($modalContent);

        $dialog->setContent($content->render());

        $this->setContent($dialog->render());

        return parent::render();
    }
}
