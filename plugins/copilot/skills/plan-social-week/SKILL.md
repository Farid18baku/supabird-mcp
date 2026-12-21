---
name: plan-social-week
description: >-
  Plan a week of social media posts from the user's SupaBird calendar, drafts,
  saved ideas and past results. Use when the user asks what to post this week,
  wants to fill empty posting slots or asks for a content plan. Don't use for a
  single post that is already written.
---

# Plan the week

## 1. Read before proposing

These tools only read the user's own data:

- `get_posting_slots` with `days: 7` for free and filled slots
- `get_scheduled_posts` for what is already queued
- `get_drafts` and `get_saved_ideas` for material that is ready
- `get_daily_performance_report` or `get_overview_analytics` for what worked

## 2. Propose

Show a table with one row per free slot: date, time and time zone, topic, source (draft, saved idea or new) and networks. Do not repeat a topic that is already queued. Do not invent slots or results.

## 3. Ideas that cost credits

`generate_ideas`, `generate_ideas_from_posts`, `search_tweets` and the writing tools use SupaBird credits. Say which tool you would call, how many times, and wait for a yes.

## 4. Schedule one by one

Show the full text of each post with its time, time zone and networks. Schedule only the posts the user approves, using `schedule_saved_post` or `schedule_post`. Follow the `schedule-social-post` skill. Approving the plan table is not approval to publish the text.

Changing the calendar itself (`add_posting_slot`, `update_posting_slot`, `remove_posting_slot`) also needs a yes.
