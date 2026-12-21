---
name: schedule-social-post
description: >-
  Schedule or cross-post a social media post through SupaBird with an explicit
  approval step. Use when the user wants a post scheduled, queued, cross-posted,
  moved or cancelled on X, LinkedIn, Threads, Bluesky, Instagram or TikTok.
  Don't use for reading analytics or for posting through other social APIs.
---

# Schedule a social post

SupaBird posts to X first and can cross-post to the user's other connected networks. It needs a SupaBird Pro or trial account.

## Steps

1. **Check the accounts.** Call `get_connected_socials`. Use only networks it reports as ready, and respect the character limits it returns. With several brands, call `list_social_sets` and ask which one.
2. **Fit each network.** Instagram needs an image or video. TikTok needs one video or JPEG/WebP photos. Neither takes threads. When the text is over a network's limit, write a shorter version for it in `platform_texts`.
3. **Pick the time.** Use a time the user gave, or a free slot from `get_posting_slots`. Never invent a slot. Resolve "tomorrow at 9" to a full date and ask for the time zone if it is unknown.
4. **Show the draft and stop.** Show, in this order: the exact text for every network, the media, the date, time and time zone, and the networks. Say that nothing is scheduled yet and ask for a yes.
5. **Only then schedule.** After an explicit yes, call `schedule_post` (or `schedule_saved_post` for an existing draft or saved idea). If the user changes the text, time or networks, show the whole draft again before calling any tool.
6. **Report what happened.** Give the scheduled time and any links the tool returns. Name every network that was skipped and why.

## Rules

- A yes covers only the post that was shown. Ask again for the next one.
- `cross_post` on a post that is already live publishes immediately. Say so before asking.
- Before posting to TikTok, ask who can see the post and whether it promotes the user's brand. Never choose for them.
- Cancel with `unschedule_post` only when the user asks. Find the `_id` with `get_scheduled_posts`, show the post, and ask for a yes.
- Media must be a public https URL. If a tool returns an upload link, show it and wait.
