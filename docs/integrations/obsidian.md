# SupaBird for Obsidian

Share a note or a selection to your networks, now or scheduled. Source: [Farid18baku/obsidian-supabird](https://github.com/Farid18baku/obsidian-supabird).

SupaBird is a social media growth agent. It supports all major social media platforms.

## What it does

- Share the open note or a selection from it.
- Pick the networks, then post now or schedule.
- Images or videos embedded in the note can go with the post.

## Requirements

- A SupaBird account. SupaBird is a paid tool with a free trial. Start the trial at [supabird.io](https://supabird.io).
- A SupaBird API key (see "Connect" below).

## Install

The plugin id is `supabird`. Install **SupaBird** from Obsidian's community plugins, turn it on, and open its settings. The source and releases are on [GitHub](https://github.com/Farid18baku/obsidian-supabird).

The plugin works on desktop and mobile. It needs Obsidian 1.5.0 or newer. It is free to install. It needs a SupaBird trial or plan.

## Connect

1. Open [x.supabird.io](https://x.supabird.io).
2. Go to **Profile**, then **API & Apps**, and create an API key.
3. Open the plugin's settings and paste the key. It is stored as plain text in the plugin's `data.json`.

You paste the key once. To stop using it, revoke it in SupaBird under Profile, then API & Apps.

## How to post, schedule or save a draft

Open a note, open SupaBird, choose the networks, then press **Post**, **Schedule** or **Save draft**.

- **Post** sends the post now.
- **Schedule** uses your next free posting slot in SupaBird, or any date and time you pick.
- **Save draft** saves the post to your SupaBird drafts, with its networks and media. You can schedule it later.

Pick the networks: X, LinkedIn, Threads, Bluesky, Instagram and TikTok. For TikTok, each time you choose who can see the post, say whether it promotes something or is AI-generated, and agree to TikTok's Music Usage Confirmation.



## Limits

- Each network's own limits are checked as you add media, and you see which network would skip the post and why before you post. Bluesky takes 4 images and Instagram takes 10. The other networks take up to 20.

## Troubleshooting

- **401, invalid key:** the key is wrong or was revoked. Create a new key in x.supabird.io under Profile, then API & Apps, and reconnect.
- **402, needs a plan or trial:** your account needs an active free trial or plan. Start or renew it at [supabird.io](https://supabird.io), then try again.
- **429, too many requests:** wait a little and try again.

## Privacy

- It reads only the open note and the images or videos it embeds.
- It writes nothing to your vault except the plugin's own `data.json`.
- For a video, it also uses the temporary upload address SupaBird returns.
- No telemetry, no ads, no self-update.
- The key is stored locally on your device, not in SupaBird's servers by this tool.
- It talks only to `api.supabird.io`, with your own API key.
- No analytics and no ads.
- [Privacy policy](https://supabird.io/privacy) and [Terms](https://supabird.io/terms).

## Support

Email [farid@supabird.io](mailto:farid@supabird.io).

[Back to all integrations](README.md)
