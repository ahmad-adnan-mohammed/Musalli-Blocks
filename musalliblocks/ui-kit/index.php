<?php

require_once "../includes/layouts/layout-start.php";
require "../includes/layouts/components/Card.php";
require "../includes/layouts/components/button.php";
?>

<link rel="stylesheet" href="../public/assets/css/style.css">



    <div class="mb-5">

        <h1 class="fw-bold">

            musalli UI

        </h1>

        <p class="text-secondary">

            Version 1.0.0.

        </p>

    </div>

    <!-- BUTTONS -->

    <section class="component-section">

        <div class="section-header">

            <h3>

                Buttons

            </h3>

            <span>

                Component 001

            </span>

        </div>

        <div class="component-preview">

            <?=
            Button::make([
                'text'=>'Primary',
                'type'=>'primary',
                'icon'=>'bi-check-lg'
            ]);
            ?>

            <?=
            Button::make([
                'text'=>'Danger',
                'type'=>'danger',
                'icon'=>'bi-trash'
            ]);
            ?>

            <?=
            Button::make([
                'text'=>'Warning',
                'type'=>'warning',
                'icon'=>'bi-pencil'
            ]);
            ?>

            <?=
            Button::make([
                'text'=>'Info',
                'type'=>'info',
                'icon'=>'bi-eye'
            ]);
            ?>

            <?=
            Button::make([
                'text'=>'Dark',
                'type'=>'dark',
                'icon'=>'bi-gear'
            ]);
            ?>
            
             <?= Button::make([
                'element'     => 'button',
                'button_type' => 'submit',
                'text'        => 'This is a submit button',
                'type'        => 'primary',
                'icon'        => 'bi-floppy'
            ]); ?>
            
    
        </div>

    </section>
    
    


<?= Card::make([
'title'=>'Sales Today',
'value'=>'₦189K',
'subtitle'=>'Revenue',
'icon'=>'bi-cash-stack',
'theme'=>'info',
'trend'=>'+8%',
'footer'=>'Today'
]); ?>

