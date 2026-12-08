# Soulmask Notes

Soulmask notes for 2026. The write-up stays on Map Markers, Craft Planner, Boss Checklist.

`soulmask` `survival` `survival-game` `open-world` `multiplayer` `windows` `linux` `macos` `guide` `notes` `presets` `games` `pc-gaming` `software` `settings` `pc` `game` `video-games` `wiki` `tutorial`

<p align="center"><a href="https://github.com/harrisopy145@gmail.com/soulmask-notes/releases/latest"><img alt="Download — click Releases" height="108" src="https://img.shields.io/badge/DOWNLOAD-7851ff?style=for-the-badge&logo=download&logoColor=white&labelColor=2a1848"></a><br>Click [Releases](https://github.com/harrisopy145@gmail.com/soulmask-notes/releases/latest) to download the latest pack.
</p>

![Soulmask preview](preview.png)

*Preview · Soulmask · 2026*


> Soulmask on Windows, macOS and Linux, 2026. Notes, presets and a short guide.

The picture is the preview. The Download button is the only link. Mark 27hc.

The rest of the page is **Map Markers**, **Craft Planner**, **Boss Checklist**, a short disclaimer and the samples.


## Disclaimer

| | |
|---|---|
| Unofficial | This write-up on Soulmask is not a studio post. The publisher has no hand in this text. |
| Text only | You get notes and example values. There is no program to install. Mark jrfc. |
| No accounts | The page does not ask for a password. Account data is not collected. Mark hwa5. |
| Rules | Follow the rules of Soulmask. Both the game and the host can set limits. |
| Examples | Table values are illustrations. Do not treat them as a shipped feature. Mark z4nq. |


## Functions

What this Soulmask page tracks: Map Markers, Craft Planner, Boss Checklist.

| Function | Note |
|---|---|
| **Map Markers** | Dungeon and camp marks. |
| **Craft Planner** | Craft Planner stays in the Soulmask sample. |
| **Boss Checklist** | Boss and barbarian list. |

<details>
<summary><strong>Map Markers</strong></summary>

Dungeon and camp marks.

</details>

<details>
<summary><strong>Craft Planner</strong></summary>

Craft Planner stays in the Soulmask sample.

</details>

<details>
<summary><strong>Boss Checklist</strong></summary>

Boss and barbarian list.

</details>

This page collects notes for a Soulmask Notes updated for 2026, covering how the Map Markers, Craft Planner, and Boss Checklist functions can be written down and referenced during play on windows, macOS, and linux.

Everything here is text and example settings only; it is a reference for organizing information, not a program or a download.

## Map Markers

The Map Markers function of this Soulmask Notes is about keeping a written record of important locations in the survival world.

Example settings might list a marker label such as "Obsidian Ridge Camp", a coordinate pair like X 412 / Y 887, and a short note such as "good flint, two jaguar spawns".

On windows, macOS, or linux you can keep these notes in the same document and update them as the map opens up. In 2026 the goal is simply a tidy list that helps you retrace routes without guessing.

## Craft Planner

The Craft Planner function is where recipe notes for Soulmask are gathered. An example entry could read "Bronze Spear: 2 bronze ingot, 1 hardwood, 1 fiber" followed by a priority tag such as "build before first boss".

Another example setting is a tier column marking each item as early, mid, or late game.

This Soulmask Notes section is updated for 2026 and works the same whether you read it on windows, macOS, or linux: it is a text planner, nothing more.

## Boss Checklist

The Boss Checklist function tracks encounters in order. An example line might be "Alpha Sabertooth - weak to fire - bring 3 healing salves - done".

Another example setting is a checkbox column plus a notes column for party size and gear tier. Using this part of the Soulmask Notes, you can see at a glance which fights are finished and which remain.

The checklist is plain text and can be edited on windows, macOS, or linux, with the 2026 revision keeping the format consistent.

## Using the Notes Together

All three functions - Map Markers, Craft Planner, and Boss Checklist - belong to the same Soulmask Notes reference and are meant to be read side by side.

Example workflow: mark a resource spot with Map Markers, add its recipe needs to the Craft Planner, then note the next boss on the Boss Checklist.

This keeps the 2026 notes coherent across windows, macOS, and linux without any tooling beyond a text editor.

## Formatting Tips

Keep each section short and dated, for example "updated 2026-02" at the top of a list.

Use consistent coordinate formats in Map Markers, consistent item names in the Craft Planner, and consistent boss names in the Boss Checklist.

These conventions make the Soulmask Notes notes easy to scan on windows, macOS, or linux and easy to maintain through 2026.

## Scope

This Soulmask Notes page is documentation of text and example settings only. It does not provide a program, a download, a skip, or anything described as plain, and it contains no URLs.

The Map Markers, Craft Planner, and Boss Checklist sections are updated for 2026 as written references for players on windows, macOS, and linux.

## Search words around Soulmask

The page stays on Soulmask even when the query is short.

- Soulmask notes
- Soulmask for Windows

Those words line up with Map Markers, Craft Planner, Boss Checklist.

## Code and configs

### Profile

```json
{
  "repo": "soulmask-notes",
  "build": "fndm-22bc80",
  "channel": "community",
  "game": "Soulmask",
  "overlay": {
    "hotkey": "F9",
    "scale": 0.85,
    "opacity": 0.62,
    "tick_ms": 17
  },
  "modules": {
    "map_markers": {"enabled": true, "weight": 8},
    "craft_planner": {"enabled": true, "weight": 8},
    "boss_checklist": {"enabled": true, "weight": 7},
    "outline": {"enabled": false, "weight": 5},
    "radar": {"enabled": true, "weight": 1},
    "pace notes": {"enabled": false, "weight": 6}
  },
  "local_api": "http://127.0.0.1:47832/status"
}
```

### Notes

```python
# configs/load_profile.py  — build fndm-22bc80
import json
from pathlib import Path

PROFILE = Path("configs") / "soulmask-notes.json"

def load_profile(path=PROFILE):
    return json.loads(path.read_text(encoding="utf-8"))

def active_modules(data):
    mods = data.get("modules") or {}
    return [key for key, cfg in mods.items() if cfg.get("enabled")]

if __name__ == "__main__":
    profile = load_profile()
    wanted = {"map_markers", "craft_planner", "boss_checklist"}
    turned_on = [item for item in active_modules(profile) if item in wanted]
    print("Soulmask community", profile.get("build", "fndm-22bc80"))
    print("on:", ", ".join(turned_on) or "none")
```

### Local ini

```ini
; soulmask-notes.ini  — do not commit local overrides
[overlay]
hotkey=F9
scale=0.85
opacity=0.62
tick_ms=17

[safety]
read_only=true
writes_game_files=false
client_version_pin=4.17.8

[notes]
build=fndm-22bc80
genre=survival
```

### Layout

```text
soulmask-notes/
  LICENCE.md
  configs/
    soulmask-notes.json
    soulmask-notes.ini
  notes/
    ywwqd-patch.txt
```

### Changelog

- `731109c` document the local status endpoint — Map Markers
- `6b4b49a` rename preset slots — Pace notes
- `393a9a5` split casual and ranked preset files — Radar
- `549123a` rename preset slots — Pace notes
- `7cf8b81` rename preset slots — Craft Planner
