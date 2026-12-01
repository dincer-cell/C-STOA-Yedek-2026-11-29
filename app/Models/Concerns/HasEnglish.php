<?php

namespace App\Models\Concerns;

/**
 * İngilizce içerik "en" (JSON) sütununda tutulur. İngilizce alan boşsa Türkçesi gösterilir.
 */
trait HasEnglish
{
    public function initializeHasEnglish(): void
    {
        $this->mergeCasts(['en' => 'array']);
    }

    public function loc(string $field)
    {
        if (app()->getLocale() === 'en') {
            $value = data_get($this->en, $field);
            if (filled($value)) {
                return $value;
            }
        }

        return $this->{$field};
    }

    public function slugFor(string $locale): string
    {
        return $locale === 'en' ? (data_get($this->en, 'slug') ?: $this->slug) : $this->slug;
    }

    public function localUrl(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? url('en/'.$this->slugFor('en')) : url($this->slug);
    }
}
