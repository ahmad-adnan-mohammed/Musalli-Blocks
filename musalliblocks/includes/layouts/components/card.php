<?php

class Card
{
    public static function make(array $data = [])
    {
        $title = $data['title'] ?? 'Card Title';
        $value = $data['value'] ?? '0';
        $subtitle = $data['subtitle'] ?? '';
        $icon = $data['icon'] ?? 'bi-grid';
        $theme = $data['theme'] ?? 'success';
        $trend = $data['trend'] ?? '';
        $footer = $data['footer'] ?? '';

        return "

        <div class='musalli-card'>

            <div class='card-header'>

                <div>

                    <h5>{$title}</h5>

                </div>

                <div class='card-icon {$theme}'>

                    <i class='bi {$icon}'></i>

                </div>

            </div>

            <div class='card-body'>

                <h2>{$value}</h2>

                <p>{$subtitle}</p>

            </div>

            <div class='card-footer'>

                <span>{$trend}</span>

                <small>{$footer}</small>

            </div>

        </div>

        ";
    }
}