<?php

class Page
{
    private string $template;

    public function __construct($template)
    {
        $this->template = $template;
    }

    public function Render($data)
    {
        $html = file_get_contents($this->template);

        foreach ($data as $key => $value) {
            $html = str_replace(
                '{{ ' . $key . ' }}',
                htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'),
                $html
            );
        }

        return $html;
    }
}
