<?php

declare(strict_types = 1);

namespace Centrex\LivewireComments\Models\Presenters;

use Centrex\LivewireComments\Models\{Comment, User};
use Illuminate\Support\HtmlString;

class CommentPresenter
{
    public function __construct(public Comment $comment) {}

    public function markdownBody(): HtmlString
    {
        return new HtmlString(app('markdown')->convertToHtml($this->comment->body));
    }

    public function relativeCreatedAt(): mixed
    {
        return $this->comment->created_at->diffForHumans();
    }

    public function replaceUserMentions($text): array|string
    {
        preg_match_all('/@(\w+)/', (string) $text, $matches);
        $usernames = $matches[1];
        $replacements = [];

        foreach ($usernames as $username) {
            $user = User::where('name', $username)->first();

            if ($user) {
                $userRoutePrefix = config('livewire-comments.users_route_prefix', 'users');

                $replacements['@' . $username] = '<a href="/' . $userRoutePrefix . '/' . $username . '">@' . $username .
                    '</a>';
            } else {
                $replacements['@' . $username] = '@' . $username;
            }
        }

        return str_replace(array_keys($replacements), array_values($replacements), $text);
    }
}
