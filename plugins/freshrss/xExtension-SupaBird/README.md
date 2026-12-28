# SupaBird for FreshRSS

Save an article as a social media post draft in [SupaBird](https://supabird.io), right from [FreshRSS](https://freshrss.org).

- A **Save as SupaBird draft** button on every article, in the normal, reading and global views, and an optional keyboard shortcut.
- Your own text template with `{title}`, `{link}`, `{feed}` and `{author}`.
- Choose the networks (X, LinkedIn, Threads, Bluesky) and the social set.
- Optionally a second button that schedules the article at a time you pick. It is off until you turn it on.

A draft is never published on its own. No article is sent to SupaBird until you press a button or your shortcut.

SupaBird is a paid app with a free trial. The extension is made by SupaBird.

## Install

1. Copy the `xExtension-SupaBird` folder into the `extensions` folder of your FreshRSS.
2. In FreshRSS, open **Settings → Extensions** and switch **SupaBird** on.

Tested with FreshRSS 1.31.1.

## Set up

1. In SupaBird, open **Profile → API & Apps** and create an API key.
2. In FreshRSS, open the settings of the extension (the gear next to it), paste the key and press **Save and test connection**.
3. Pick the social set, the networks and the text template, then save.

Every FreshRSS user has their own key and settings.

## What is sent where

Only your FreshRSS server talks to `https://api.supabird.io`, never your browser. When you press the button it sends the draft text made from your template, the chosen networks and social set, and the time if you schedule. Without a press, the only requests are the ones the settings page makes: the connection test and the list of your social sets.

The API key is kept in your FreshRSS user configuration (`data/users/<name>/config.php`) on your server, like other extension settings. It is never sent back to the browser or written to the logs.

Instagram and TikTok are not offered because posts there need a picture or video.

## Licence

MIT
