# SupaBird browser extension (Chrome, Edge, Firefox)

Write, post and schedule from any tab. The extension puts SupaBird's composer in your browser toolbar.

SupaBird is a social media growth agent. It supports all major social media platforms.

## What it does

- Write a post or a thread, add photos or video and emoji, and pick the networks.
- Post now, or schedule it.
- Share what you are reading: right-click a page, a selection or an image and choose **Share with SupaBird**. The composer opens with the title and link, the quoted text and link, or the image and link filled in.
- **Calendar** shows what was posted, what is scheduled (with Unschedule) and which slots are free.
- **Library** holds your SupaBird drafts and saved ideas. One click loads them into the composer.
- Keyboard shortcuts: **New post** (suggested Alt+Shift+P) and **Share this page**. Change them on your browser's shortcut page.

## Requirements

- A SupaBird account. SupaBird is a paid tool with a free trial. Start the trial at [supabird.io](https://supabird.io).
- A SupaBird API key (see "Connect" below).

## Install

Find **SupaBird: Post & Schedule to X, LinkedIn & More** in the Chrome Web Store or Microsoft Edge Add-ons. In Firefox Add-ons it is named **SupaBird: Post & Schedule to X & More**. Add it to your browser, then pin it to the toolbar.

The extension is free to install. It needs a SupaBird trial or plan.

## Connect

1. Open [x.supabird.io](https://x.supabird.io).
2. Go to **Profile**, then **API & Apps**, and create an API key.
3. Open the extension and paste the key. It stays on your device.

You paste the key once. To stop using it, revoke it in SupaBird under Profile, then API & Apps.

## How to post, schedule or save a draft

Click the SupaBird icon, or right-click a page and choose **Share with SupaBird**. Write your post, add media, choose the networks, then press **Post**, **Schedule** or **Save draft**.

- **Post** sends the post now.
- **Schedule** uses your next free posting slot in SupaBird, or any date and time you pick.
- **Save draft** saves the post to your SupaBird drafts, with its networks and media. You can schedule it later.

Pick the networks: X, LinkedIn, Threads, Bluesky, Instagram and TikTok. For TikTok, each time you choose who can see the post, say whether it promotes something or is AI-generated, and agree to TikTok's Music Usage Confirmation.

![Posting from any tab](img/ext-screenshot-1-post-from-any-tab.png)

![Scheduling a post](img/ext-screenshot-2-schedule.png)

![Right-click Share with SupaBird](img/ext-screenshot-3-right-click.png)

## Limits

- Up to 20 photos and videos per post.
- Each network's own limits are checked as you add media, and you see which network would skip the post and why before you post. Bluesky takes 4 images and Instagram takes 10. The other networks take up to 20.
- Video is supported in the extension and at x.supabird.io.

## Troubleshooting

- **401, invalid key:** the key is wrong or was revoked. Create a new key in x.supabird.io under Profile, then API & Apps, and reconnect.
- **402, needs a plan or trial:** your account needs an active free trial or plan. Start or renew it at [supabird.io](https://supabird.io), then try again.
- **429, too many requests:** wait a little and try again.

## Privacy

- The extension never reads the pages you browse. It only sees a page's title and address when you choose **Share with SupaBird** or the share shortcut.
- For a video, it also sends the file to the SupaBird storage link that api.supabird.io hands out.
- **Disconnect** in Settings removes the key from your device. Uninstalling removes all local data.
- The key is stored locally on your device, not in SupaBird's servers by this tool.
- It talks only to `api.supabird.io`, with your own API key.
- No analytics and no ads.
- [Privacy policy](https://supabird.io/privacy) and [Terms](https://supabird.io/terms).

## Support

Email [farid@supabird.io](mailto:farid@supabird.io).

[Back to all integrations](README.md)
