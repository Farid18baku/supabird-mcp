# SupaBird for Webflow

Post and schedule your Webflow pages to your networks, without leaving the Designer.

SupaBird is a social media growth agent. It supports all major social media platforms.

## What it does

- Open the app and the composer is already filled in from the page you have selected: its title, its SEO or Open Graph description, its Open Graph image and its live link (your site's published domain, or its webflow.io address if that is the only one, plus the page's path).
- Switch pages in the Designer and the post follows.
- Write a post or a thread, add photos and emoji.
- A Published screen shows a View link for every network, or the reason a network failed.

## Requirements

- A SupaBird account. SupaBird is a paid tool with a free trial. Start the trial at [supabird.io](https://supabird.io).
- A SupaBird API key (see "Connect" below).

## Install

Install **SupaBird** from the Webflow Marketplace, then open it in the Webflow Designer from the Apps panel.

The app is free to install. The SupaBird service is paid, with a free trial.

## Connect

1. Open [x.supabird.io](https://x.supabird.io).
2. Go to **Profile**, then **API & Apps**, and create an API key.
3. Open the app and paste the key once. It stays in your browser on this device.

You paste the key once. To remove it from this browser, press **Disconnect** at the top right of the app. To stop the key working everywhere, revoke it in SupaBird under Profile, then API & Apps.

## How to post, schedule or save a draft

Select a page, edit the words, choose the networks, then press **Post**, **Schedule** or **Save draft**.

- **Post** sends the post now.
- **Schedule** uses your next free posting slot in SupaBird, or any date and time you pick.
- **Save draft** saves the post to your SupaBird drafts, with its networks and media. You can schedule it later.

Pick the networks: X, LinkedIn, Threads, Bluesky, Instagram and TikTok. For TikTok, each time you choose who can see the post, say whether it promotes something or is AI-generated, and agree to TikTok's Music Usage Confirmation.

![Share the current page](img/webflow-1-share-page.png)

![Schedule](img/webflow-2-schedule.png)

![Six networks](img/webflow-3-six-networks.png)

## Limits

- Up to 20 photos per post.
- Photos only for now. Video uploads are only in the SupaBird browser extension and x.supabird.io.
- Each network's own limits are checked as you add media, and you see which network would skip the post and why before you post. Bluesky takes 4 images and Instagram takes 10. The other networks take up to 20.

## Troubleshooting

- **401, invalid key:** the key is wrong or was revoked. Create a new key in x.supabird.io under Profile, then API & Apps, and reconnect.
- **402, needs a plan or trial:** your account needs an active free trial or plan. Start or renew it at [supabird.io](https://supabird.io), then try again.
- **429, too many requests:** wait a little and try again.

## Privacy

- The app reads only the page you have open in the Designer (title, description, image, slug, site domains). It does not read or change your design or your CMS.
- There is no SupaBird server for this app besides the SupaBird API, and no copy of your site is kept.
- The key is stored locally on your device, not in SupaBird's servers by this tool.
- It talks only to `api.supabird.io`, with your own API key.
- No analytics and no ads.
- [Privacy policy](https://supabird.io/privacy) and [Terms](https://supabird.io/terms).

## Support

Email [farid@supabird.io](mailto:farid@supabird.io).

[Back to all integrations](README.md)
