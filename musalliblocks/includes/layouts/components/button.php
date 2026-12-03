<?php

require_once "BaseComponent.php";

class Button extends BaseComponent
{
    public function render(): string
    {
        $text         = $this->get('text', 'Button');
        $type         = $this->get('type', 'primary');
        $size         = $this->get('size', 'md');
        $icon         = $this->get('icon', '');
        $disabled     = $this->get('disabled', false);

        // Component type
        $element      = $this->get('element', 'a');

        // Link button
        $url          = $this->get('url', '#');

        // Form button
        $buttonType   = $this->get('button_type', 'button');

        ob_start();

        // -----------------------------
        // LINK BUTTON (<a>)
        // -----------------------------
        if ($element === 'a') :
        ?>

            <a
                href="<?= htmlspecialchars($url) ?>"
                class="btn-musalli btn-<?= htmlspecialchars($type) ?> btn-<?= htmlspecialchars($size) ?> <?= $disabled ? 'disabled' : '' ?>"
                <?= $disabled ? 'aria-disabled="true"' : '' ?>
            >

                <?php if ($icon): ?>
                    <i class="bi <?= htmlspecialchars($icon) ?>"></i>
                <?php endif; ?>

                <span><?= htmlspecialchars($text) ?></span>

            </a>

        <?php

        // -----------------------------
        // FORM BUTTON (<button>)
        // -----------------------------
        else :

        ?>

            <button
                type="<?= htmlspecialchars($buttonType) ?>"
                class="btn-musalli btn-<?= htmlspecialchars($type) ?> btn-<?= htmlspecialchars($size) ?>"
                <?= $disabled ? 'disabled' : '' ?>
            >

                <?php if ($icon): ?>
                    <i class="bi <?= htmlspecialchars($icon) ?>"></i>
                <?php endif; ?>

                <span><?= htmlspecialchars($text) ?></span>

            </button>

        <?php

        endif;

        return ob_get_clean();
    }

    public static function make(array $config = []): string
    {
        return (new self($config))->render();
    }
}