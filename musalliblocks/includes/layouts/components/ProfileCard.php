<?php

require_once "BaseComponent.php";

class ProfileCard extends BaseComponent
{
    public function render(): string
    {
        $title = $this->get('title', 'Profile');

        $icon = $this->get('icon', 'bi-person');

        $actions = $this->get('actions', '');

        $content = $this->get('content', '');

        ob_start();
?>

<div class="card-musalli">

    <div class="card-header d-flex justify-content-between align-items-center">

        <div>

            <h4 class="mb-0">

                <i class="bi <?= htmlspecialchars($icon) ?>"></i>

                <?= htmlspecialchars($title) ?>

            </h4>

        </div>

        <div>

            <?= $actions ?>

        </div>

    </div>

    <div class="card-body">

        <?= $content ?>

    </div>

</div>

<?php

        return ob_get_clean();
    }

    public static function make(array $config = []): string
    {
        return (new self($config))->render();
    }
}