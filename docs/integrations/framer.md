# SupaBird for Framer

Share your Framer pages and CMS posts on every network. Find it in the [Framer Marketplace](https://www.framer.com/marketplace/plugins/supabird/).

SupaBird is a social media growth agent. It supports all major social media platforms.

## What it does

- Share the page you have open: the post gets the page's title and its live link.
- Share a CMS item: pick a collection, pick an item (newest first). The post is filled in with "New on the blog: {title}", the link and the cover image. Add the item's summary with one tick.
- Check and fix the link before you post. Framer does not give plugins a CMS item's public address, so the plugin works it out from the collection's detail page and the item's slug. It shows the link in an editable field and lets you open it to check.
- Write a post or a thread, add photos and emoji.
- Works in Framer's light and dark themes.

## Requirements

- A SupaBird account. SupaBird is a paid tool with a free trial. Start the trial at [supabird.io](https://supabird.io).
- A SupaBird API key (see "Connect" below).

## Install

Open the [SupaBird page in the Framer Marketplace](https://www.framer.com/marketplace/plugins/supabird/) and install the plugin. Then open **SupaBird** from the Plugins menu in Framer.

The plugin is free to install. It needs a SupaBird trial or plan.

## Connect

1. Open [x.supabird.io](https://x.supabird.io).
2. Go to **Profile**, then **API & Apps**, and create an API key.
3. First time: choose **I'm new to SupaBird** (start your free trial, then create an API key) or **I already have an account** (create an API key). Paste the key once. It is stored only in the plugin's local storage, not in your Framer project.

You paste the key once. To stop using it, revoke it in SupaBird under Profile, then API & Apps.

## How to post, schedule or save a draft

Pick a page or a CMS item, write your post, then press **Post**, **Schedule** or **Save draft**.

- **Post** sends the post now.
- **Schedule** uses your next free posting slot in SupaBird, or any date and time you pick.
- **Save draft** saves the post to your SupaBird drafts, with its networks and media. You can schedule it later.

Pick the networks: X, LinkedIn, Threads, Bluesky, Instagram and TikTok. For TikTok, each time you choose who can see the post, say whether it promotes something or is AI-generated, and agree to TikTok's Music Usage Confirmation.

![Share this page](img/framer-1-this-page.png)

![Share a CMS item](img/framer-2-cms-item.png)

![Post or schedule](img/framer-3-post-or-schedule.png)

## Limits

- Up to 20 photos per post.
- Photos only for now. Video uploads are only in the SupaBird browser extension and x.supabird.io.
- Each network's own limits are checked as you add media, and you see which network would skip the post and why before you post. Bluesky takes 4 images and Instagram takes 10. The other networks take up to 20.
- The site must be published to have a live link. Draft CMS items are skipped because they have no live page.

## Troubleshooting

- **401, invalid key:** the key is wrong or was revoked. Create a new key in x.supabird.io under Profile, then API & Apps, and reconnect.
- **402, needs a plan or trial:** your account needs an active free trial or plan. Start or renew it at [supabird.io](https://supabird.io), then try again.
- **429, too many requests:** wait a little and try again.
- **No link for a CMS item:** publish the site first, and check the link in the editable field.

## Privacy

- The plugin reads your project's pages, CMS collections and publish information to fill in the post. It changes nothing in your project.
- The key is stored locally on your device, not in SupaBird's servers by this tool.
- It talks only to `api.supabird.io`, with your own API key.
- No analytics and no ads.
- [Privacy policy](https://supabird.io/privacy) and [Terms](https://supabird.io/terms).

## Support

Email [farid@supabird.io](mailto:farid@supabird.io).

[Back to all integrations](README.md)
