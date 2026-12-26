# SupaBird for Figma

Select frames in Figma and post or schedule them to your networks. A design goes from the canvas to your audience without exporting files.

SupaBird is a social media growth agent. It supports all major social media platforms.

## What it does

- Select up to 20 frames. They become the images of your post (a carousel), in the order Figma gives them. The strip follows your selection.
- Write the post (or a thread) and add emoji.
- After posting, see each network's result with a link to the live post.
- A frame that is heavy or in a format a network prefers not to get is exported again as a JPG.

## Requirements

- A SupaBird account. SupaBird is a paid tool with a free trial. Start the trial at [supabird.io](https://supabird.io).
- A SupaBird API key (see "Connect" below).

## Install

Install **SupaBird: Post designs to social** from the Figma Community, then run it from the Plugins menu in a Figma Design file. It does not work in FigJam, Slides or Dev Mode.

The plugin is free to install. It needs a SupaBird trial or plan.

## Connect

1. Open [x.supabird.io](https://x.supabird.io).
2. Go to **Profile**, then **API & Apps**, and create an API key.
3. Open the plugin and paste the key. It stays on your computer, in Figma's local plugin storage.

You paste the key once. To stop using it, revoke it in SupaBird under Profile, then API & Apps.

## How to post, schedule or save a draft

Select your frames, write your post, choose the networks, then press **Post**, **Schedule** or **Save draft**.

- **Post** sends the post now.
- **Schedule** uses your next free posting slot in SupaBird, or any date and time you pick.
- **Save draft** saves the post to your SupaBird drafts, with its networks and media. You can schedule it later.

Pick the networks: X, LinkedIn, Threads, Bluesky, Instagram and TikTok. For TikTok, each time you choose who can see the post, say whether it promotes something or is AI-generated, and agree to TikTok's Music Usage Confirmation.

![Post frames](img/figma-1-post-frames.png)

![Schedule](img/figma-2-schedule.png)

![Save draft](img/figma-3-save-draft.png)

## Limits

- Up to 20 frames per post.
- Photos only for now. Frames go out as images. Video posts are made with the SupaBird browser extension or at x.supabird.io.
- Each network's own limits are checked as you add media, and you see which network would skip the post and why before you post. Bluesky takes 4 images and Instagram takes 10. The other networks take up to 20.

## Troubleshooting

- **401, invalid key:** the key is wrong or was revoked. Create a new key in x.supabird.io under Profile, then API & Apps, and reconnect.
- **402, needs a plan or trial:** your account needs an active free trial or plan. Start or renew it at [supabird.io](https://supabird.io), then try again.
- **429, too many requests:** wait a little and try again.

## Privacy

- It exports the frames you select, and only when you select them. It does not read or change anything else in your file, and it never edits your design.
- The key is stored locally on your device, not in SupaBird's servers by this tool.
- It talks only to `api.supabird.io`, with your own API key.
- No analytics and no ads.
- [Privacy policy](https://supabird.io/privacy) and [Terms](https://supabird.io/terms).

## Support

Email [farid@supabird.io](mailto:farid@supabird.io).

[Back to all integrations](README.md)
