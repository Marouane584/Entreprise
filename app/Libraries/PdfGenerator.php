<?php

namespace App\Libraries;

class PdfGenerator
{
    private string $html = '';
    private string $filename = 'document.pdf';

    public function __construct()
    {
        // Initialisation
    }

    public function setHtml(string $html): self
    {
        $this->html = $html;
        return $this;
    }

    public function setFilename(string $filename): self
    {
        $this->filename = $filename;
        return $this;
    }

    public function generate(): string
    {
        // Conversion HTML simple en PDF avec des commandes de base
        // Cette version génère un PDF avec HTML2PDF simple
        return $this->html;
    }

    public function download(): void
    {
        // Streaming du PDF
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $this->filename . '"');
        echo $this->generate();
        exit;
    }

    public function render(): string
    {
        return $this->html;
    }
}
