# SupaBird for Airtable

Turn Airtable records into posts and schedule them with SupaBird. Your base becomes a content calendar that actually posts.

SupaBird is a social media growth agent. It supports all major social media platforms.

## What it does

- **Compose:** pick a record (or select one in your grid). The composer opens with the text from the field you chose and the images from the attachment field you chose.
- **Scheduled:** every post scheduled in your SupaBird account, with **Unschedule**.
- **Settings:** your connection and the field mapping.
- Nothing is posted unless you press Schedule or Post. The extension never changes your records.

## Requirements

- A SupaBird account. SupaBird is a paid tool with a free trial. Start the trial at [supabird.io](https://supabird.io).
- A SupaBird API key (see "Connect" below).

## Install

Add the **SupaBird** extension to a base from the Airtable Marketplace.

The extension is free. The SupaBird account behind it is paid, with a free trial.

## Connect

1. Open [x.supabird.io](https://x.supabird.io).
2. Go to **Profile**, then **API & Apps**, and create an API key.
3. Choose **I already have an account** (or start the free trial) and paste your key. Then choose the table, the field that holds the post text and, if you want photos, an attachment field, and press **Continue**. The extension does not look for fields with particular names. The key is stored in this browser's local storage, not in the base, and each person pastes their own. **Disconnect** in Settings removes it.

You paste the key once. To stop using it, revoke it in SupaBird under Profile, then API & Apps.

## How to post, schedule or save a draft

Pick a record, edit the text, choose the networks, then press **Post**, **Schedule** or **Save draft**.

- **Post** sends the post now.
- **Schedule** uses your next free posting slot in SupaBird, or any date and time you pick.
- **Save draft** saves the post to your SupaBird drafts, with its networks and media. You can schedule it later.

Pick the networks: X, LinkedIn, Threads, Bluesky, Instagram and TikTok. For TikTok, each time you choose who can see the post, say whether it promotes something or is AI-generated, and agree to TikTok's Music Usage Confirmation.

![Post from a record](img/airtable-1-post-from-record.png)

![Choose fields](img/airtable-3-choose-fields.png)

![Scheduled posts](img/airtable-4-scheduled.png)

## Limits

- Up to 20 images per post. Only image attachments are used. PDFs and other files are skipped.
- Photos only for now. Videos can't be uploaded from an Airtable extension yet. Use the SupaBird browser extension or x.supabird.io for video.
- The posting limits (characters, photos) are those of each network and SupaBird's API.

## Troubleshooting

- **401, invalid key:** the key is wrong or was revoked. Create a new key in x.supabird.io under Profile, then API & Apps, and reconnect.
- **402, needs a plan or trial:** your account needs an active free trial or plan. Start or renew it at [supabird.io](https://supabird.io), then try again.
- **429, too many requests:** wait a little and try again.

## Privacy

- It sends your API key, the post text, the networks you chose, the image links from the record, and the schedule time.
- The field mapping (table and field ids) is saved in the base's global config. It holds no secret.
- If your browser blocks storage for the extension, the key is kept only until you close it.
- The key is stored locally on your device, not in SupaBird's servers by this tool.
- It talks only to `api.supabird.io`, with your own API key.
- No analytics and no ads.
- [Privacy policy](https://supabird.io/privacy) and [Terms](https://supabird.io/terms).

## Support

Email [farid@supabird.io](mailto:farid@supabird.io).

[Back to all integrations](README.md)
