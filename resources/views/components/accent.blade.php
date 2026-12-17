@props(['text', 'word'])
{{-- Sets the first occurrence of $word in $text in the italic accent face.
     Both are escaped first; when a translation does not contain the word, the
     heading simply renders plain. --}}
{!! \Illuminate\Support\Str::replaceFirst(e($word), '<span class="kj-accent">'.e($word).'</span>', e($text)) !!}
