---
name: supabird
description: >-
  Use SupaBird's MCP tools to draft, schedule, and review social media posts.
  Use when the user wants to find post ideas or viral posts, write posts in
  their own style, schedule or cross-post content, check drafts and posting
  slots, or review post performance. Don't use for general software
  engineering, local file editing, or non-SupaBird social API integrations.
---

# SupaBird

SupaBird is a social media growth agent. Its MCP tools work on the user's own SupaBird account: they draft, schedule, publish, reply and review. Scheduled posts and replies are public. Posts are made on X first and can be cross-posted to the user's other connected networks.

## Sign-in

Authentication is OAuth with the user's SupaBird account (a paid app with a free trial; no free plan). Never ask for passwords or keys in the chat. If a SupaBird tool is missing or fails with an authentication error, tell the user to run `hermes mcp login supabird` in a terminal, sign in to SupaBird in the browser, then run `/reload-mcp` or start a new session.

Every tool call, with its arguments, goes to SupaBird's server (`https://api.supabird.io/mcp`), which uses AI models, public-data services and the user's connected social networks to answer. Do not put secrets or unrelated private material in the arguments.

Hermes asks the user to approve SupaBird tool calls. That prompt does not replace the yes this skill requires: get the yes first, with the text and cost in view. If the user denies a call, do not retry it.

## Credits: what costs money

SupaBird usage is paid from the user's SupaBird credit balance: **1 credit = $0.01**. The Pro plan includes 600 credits a month and users can buy top-ups. SupaBird is a paid app with a free trial; there is no free plan. The MCP server needs a plan or an active trial; when the balance reaches 0, the tools stop until the monthly credits renew or the user tops up. A tool uses credits only when it makes a paid call for the user (publishing on X, an AI model writing or ranking, a scraper reading another network, or reading public X data), and only when that provider answers. Prices follow the providers' list prices, so the figures below are estimates ("about" = a typical call, "up to" = the highest seen) and can change.

| What | Tools | Credits per call |
| --- | --- | --- |
| Posting and cross-posting | `schedule_post`, `schedule_saved_post`, `cross_post` | No credits (except X, $0.03 per post); see "Posting cost" below |
| Writing 1 to 5 drafts | `write_in_my_style`, `write_in_supabird_style`, `write_like_my_creators`, `write_like_creator` | about 1, up to 3.3 |
| Learning a creator's style | `learn_creator_style` | about 9, up to 14 |
| 5 to 20 post ideas | `generate_ideas`, `generate_ideas_from_posts` | about 6, up to 47 (more ideas cost more); from January 1, 2027 about twice that |
| Posts from a YouTube video | `generate_posts_from_video` | about 7 (longer videos cost more); from January 1, 2027 about twice that |
| X search | `search_tweets` | about 6, 9 in 10 calls under 23, up to 76 |
| Filtering up to 40 posts | `filter_posts` | under 1 |
| A day's X performance report | `get_daily_performance_report` | often no credits; about 0.6, up to 2.7 |
| New Content Machine search | `create_content_machine_search` | about 5, large run 9 |
| One more Content Machine run | `find_more_content_machine_posts` | about 2, large run 5 |
| A post from a Content Machine post | `write_from_content_machine_post` | about 0.6, up to 1.7; from January 1, 2027 about twice that |
| New Engage Discover search, or one more run | `create_discover_search`, `find_more_discover_posts` | about 6 (X only), about 11 (every network), large run 35 |
| Changing a Discover search | `update_discover_search` | no credits, unless the search words change: then one run as above |
| New comments and replies | `get_comments` | about 1, up to 2 |
| X data, single lookups | `get_article`, `get_community_info`, `get_space_detail`, `get_trends`, `check_follow_relationship`, `get_user_followers_ids` | 0.03 |
| X data, posts | `search_community_tweets`, `get_community_tweets`, `get_list_tweets`, `get_tweet_quotes`, `get_tweet_replies`, `get_tweet_replies_v2`, `get_tweet_thread_context`, `get_tweets_by_ids`, `get_user_last_tweets`, `get_user_mentions`, `get_user_timeline` | 0.03 per post returned (about 0.6 a page), at least 0.03 |
| X data, profiles | `get_community_members`, `get_community_moderators`, `get_list_followers`, `get_list_members`, `get_tweet_retweeters`, `batch_get_users_by_ids`, `get_user_info`, `get_user_about`, `search_users` | 0.036 per profile returned (about 0.72 a page), at least 0.03 |
| X data, follower profiles | `get_user_followers`, `get_user_followings`, `get_user_verified_followers` | 0.002 to 0.006 per profile, at least 0.12 |
| X list timeline | `get_list_timeline` | 0.3 plus 0.03 per post (about 0.9 a page) |
| Everything else | every other SupaBird tool (listing and saving the user's own data, drafts, slots, uploads, analytics, daily tasks, replies sent through the user's own account) | no credits |

- Content Machine and Discover searches read each network the user picks: Reddit, LinkedIn, YouTube and Instagram 0.38 credits per network per search, X 0.03 per post read, web news 0.024 per query; TikTok, Threads and Bluesky use no credits. More networks cost more.
- An X data page is usually about 20 items. Reading the next page (with `cursor`) is a new paid call.

**Posting cost.** Calling `schedule_post` or `schedule_saved_post` costs nothing. X charges for each post that goes out, and SupaBird passes that on when the post is published on X, not when it is scheduled:

| On X | Credits | US$ |
| --- | --- | --- |
| A post, or one part of a thread, without a link | 3 | $0.03 |
| A post, or one part of a thread, that contains a link (any text with `http://`, `https://` or `www`) | 40 | $0.40 |
| Each photo or video | 3 | $0.03 |
| Auto-repost, when turned on in SupaBird | 3 | $0.03 |
| LinkedIn, Threads, Bluesky, Instagram, TikTok, Facebook | 0 | no credits |

A post unscheduled before it goes out costs nothing. Example: a 4-part thread without links and with one image costs 4 × 3 + 3 = 15 credits ($0.15). `cross_post` and `unschedule_post` use no credits.

**Paid-tool gate.** Before every call to a tool that can use credits (every row of the credits table except posting, which rule 1 covers, and "Everything else"):

1. Tell the user which tool you are about to call, with its parameters (the search prompt, the topic or text, the creator, the video URL, the networks of a search) and the count (number of searches, ideas, drafts, pages or lookups).
2. Show the estimated cost from the table in credits and dollars (count times the price; give the typical figure and the "up to" figure where the table has both).
3. Wait for an explicit yes. A yes covers only the calls you listed; you may list several calls at once with their total. Ask again before any further paid call, including the next page of results and a retry with different parameters.

Never run several searches or idea jobs for one request unless the user approved that number.

## Rules that apply to every task

1. **Confirm before anything goes out or changes.** Wait for an explicit yes before any call that posts, schedules, replies, changes, deletes or costs credits, including a tool not named here. Show exactly what will happen:
   - `schedule_post`, `schedule_saved_post`: the exact post text, the date and time, the networks, and what this post will cost. If it goes to X, say that posting to X costs $0.03, charged when the post goes out on X (not now, and nothing if it is unscheduled before then), and work out the total from "Posting cost" when the post has a link, photos or videos, or several thread parts. If it also goes to other networks (`also_post_to`), add that the other networks use no credits.
   - `cross_post`: the post and the networks being added, and that cross-posting to them uses no credits.
   - `unschedule_post`: the post being cancelled (no credits).
   - `edit_post`: the draft or scheduled post, its old and new text, time, media and networks. A scheduled post stays scheduled, so the new version is what goes out publicly.
   - `save_draft`, `save_editing_style`, `update_editing_style`, `remove_editing_style`: what will be saved, changed or removed.
   - `add_posting_slot`, `update_posting_slot`, `remove_posting_slot`: the slot being added, changed or removed, with its day and time (for an update, the old and the new values).
   - `save_content_machine_post`: the post being saved to the user's library (author and text).
   - `learn_creator_style`: the creator whose style will be learned and added to the user's account, together with the credit cost (see the paid-tool gate).
   - `reply_to_discover_post`, `reply_to_comment`: the exact reply text, the post or comment it answers, and the account it goes out from. The reply is public; it uses no credits.
   - `update_comment` (hide, like or mark done) and `set_comment_rules` (auto-like and spam rules): what will change.
   - `update_content_machine_search`, `update_discover_search`, `delete_content_machine_search`, `delete_discover_search`: the search and what will change or be deleted. When an update changes a Discover search's words, it also runs a paid search: show that cost too.
2. **Ask for what is missing.** Several tools need inputs the user has not given (draft count, length, writing style, networks to search, who can see a TikTok post). Ask once instead of guessing defaults.
3. **Show tool output as returned.** Display post text, reports and links in full. Do not shorten or rewrite them. After a post is scheduled or published, show the `published_urls` as links.
4. **Long jobs, bounded polling.** If a tool returns `status: "running"` with a `job_id`, call `check_job_status` with that `job_id` about every 10 seconds instead of calling the original tool again. Idea generation returns a `job_id` too: poll `check_ideas_status` the same way. Stop after about 3 minutes (18 checks) if the job is still not `completed` or `failed`: tell the user it is still running, give the `job_id`, and ask whether to keep checking. Never poll without a limit, and never start the job again to speed it up (that would be charged twice).
5. **Several brands.** Call `list_social_sets` when the user may have more than one set. With one set, do not mention sets. With several and no set named, ask which one before scheduling.
6. **Do not claim what did not happen.** If a network is not connected, needs a reconnect, or is over its character limit, say it was skipped. Accounts are connected in the SupaBird app under Account, My Socials; the tools cannot connect them.
7. **Only when the user asks:** `complete_daily_task`, `update_discover_post`, `skip_content_machine_post` and `dismiss_update_notice` change the user's lists; call them only when the user says so.

## Draft

- **Find ideas and inspiration:** `search_tweets` takes the user's request in plain words as `prompt` (do not turn it into search operators). `generate_ideas` needs four answers first: writing style (`myStyle` or `creators`), idea source (`user` or `creator`), how many ideas (5 to 20) and creator usernames when a creator is involved. `generate_posts_from_video` writes posts from a YouTube video. All of these pass the paid-tool gate first; then poll `check_ideas_status` within the limit in rule 4.
- **Write a post:** `write_in_my_style` (the user's own voice), `write_in_supabird_style` (their voice plus saved creator patterns), `write_like_my_creators` and `write_like_creator` (another creator's voice). Ask for the topic or text, the number of drafts (1 to 5), the length and whether the formatting is standard or punchy, then pass the paid-tool gate. Present every draft in full and let the user pick or edit. When the user wants someone else's post as inspiration, write an original post from it and never present another person's post as theirs.
- **Reuse saved work:** `get_drafts` lists saved drafts, `get_saved_ideas` lists saved ideas, `get_content_machine_feed` shows the posts SupaBird picked for the user today. Saving one with `save_content_machine_post` needs a yes first (rule 1).
- **Content Machine:** `get_content_machine_searches` lists the user's searches. `create_content_machine_search` starts a new one on the networks the user picks and `find_more_content_machine_posts` runs it again; `write_from_content_machine_post` writes a post from a found post. All three pass the paid-tool gate first.

## Schedule

1. Call `get_connected_socials` first when the user names a network or says "everywhere", so you only target networks that are ready. Instagram needs an image or video. TikTok needs one video or JPEG/WebP photos. Neither supports threads.
2. Pick the time. `get_posting_slots` shows free, filled and past slots, and the user can choose one of them. Never invent slot times. For a draft or saved idea, `schedule_saved_post` accepts a `scheduled_date` or `next_free_slot: true`. Changing the calendar itself (`add_posting_slot`, `update_posting_slot`, `remove_posting_slot`) needs a yes first (rule 1).
3. For a new post use `schedule_post`. It posts to X only unless the user asked for other networks, in which case pass `also_post_to`. Use `platform_texts` for a shorter caption on a network with a lower limit.
4. Media: `schedule_post` takes public image URLs. When it returns `needs_upload_link`, show the upload link to the user and wait, or use `create_image_upload` / `create_video_upload`. Do not put file contents in the arguments.
5. Before cross-posting to TikTok, ask who can see the post and whether it promotes the user's brand, and pass the answers. Never choose that for them.
6. To add networks to a post that is already queued, use `cross_post` with the post's `_id` from `get_scheduled_posts`.

## Review

- **What is queued:** `get_scheduled_posts`. To cancel, `unschedule_post` with the post's `_id` (the post goes back to Drafts), only after the user asks.
- **Yesterday or a given day:** `get_daily_performance_report` (optionally with a `local_date`).
- **What works over time:** `get_overview_analytics`. If it reports that no overview exists yet, tell the user to open Analytics in the SupaBird app.
- **What to do today:** `get_daily_tasks`, then offer to help with the tasks using the other tools. Do not mark tasks complete yourself (`complete_daily_task` only when the user says a task is done).
- **Posts worth replying to:** `search_tweets` for the topic, or `get_list_tweets` and `get_community_tweets` followed by `filter_posts` (all pass the paid-tool gate). With Engage, `create_discover_search` or `find_more_discover_posts` (paid-tool gate) finds posts and `get_discover_feed` lists them. Write a reply only when the user asks for one, and send it with `reply_to_discover_post` only after a yes (rule 1).
- **Comments on the user's posts:** `get_comments` (paid-tool gate) collects new comments and replies from every network. Answer with `reply_to_comment` only after a yes (rule 1).

## Example requests

- "Find viral posts about building in public and write two of them in my style." Say that one `search_tweets` search costs about 6 credits ($0.06), up to 76 ($0.76), and wait for a yes. Then ask for length and formatting, say that `write_in_my_style` for 2 drafts costs about 1 credit ($0.01), up to 3.3, and wait for a yes before calling it.
- "Schedule this for tomorrow at 9 and also put it on LinkedIn." Use `get_connected_socials`, confirm the text, time and networks, say that posting to X costs $0.03 (more with a link or media) and LinkedIn uses no credits, wait for a yes, then `schedule_post` with `also_post_to`.
- "Add a 6 pm slot on weekdays." Show the slots that would be added (days and time), wait for a yes, then `add_posting_slot`.
- "How did my posts do yesterday?" Use `get_daily_performance_report`.
- "What is in my queue this week?" Use `get_scheduled_posts` and `get_posting_slots`.
