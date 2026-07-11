# Cocolani Islands - Server Emulator

This is a private server emulator for Cocolani Islands, built as a set of ActionScript extensions running on SmartFoxServer PRO 1.6.6.

---

## Requirements

### SmartFoxServer PRO 1.6.6

You need SmartFoxServer PRO version 1.6.6 specifically. This is old, proprietary software.

You can find archived copies at:
- https://www.smartfoxserver.com (official site, may no longer distribute this version)
- Archive.org / Wayback Machine searches for `SmartFoxServerPRO_1.6.6`
- Various game dev archive communities

The server runs on Java and includes its own bundled JRE under the `jre/` folder.

### XAMPP (Old Version)

This project requires an old version of XAMPP to match the original environment:

- **PHP version:** 5.4.31
- **MySQL version:** 5.5.39
- **phpMyAdmin version:** 4.2.7.1

You can download old XAMPP releases from:
https://sourceforge.net/projects/xampp/files/XAMPP%20Windows/

Look for XAMPP version **1.8.3** which ships with the required PHP and MySQL versions.

---

## Setup

### 1. Install XAMPP

Install the old XAMPP version listed above. Start the Apache and MySQL services from the XAMPP Control Panel.

### 2. Import the Database

1. Open phpMyAdmin at `http://localhost/phpmyadmin`
2. Create a new database named `cocolani_battle`
3. Import the file `Server/sfsExtensions/cocolani/cocolani_battle.sql` into that database

### 3. Configure the Server

1. Copy `Server/sfsExtensions/cocolani/config_template.xml` to `Server/config.xml` (it may already be present)
2. Edit `Server/config.xml` if you need to change the server IP or port
3. By default the server listens on all interfaces (`*`) on port **9339**

### 4. Place the Extensions

The extension files under `Server/sfsExtensions/cocolani/src/` must be in the correct location inside the SmartFoxServer extensions folder. They are already placed at:

```
Server/sfsExtensions/cocolani/
```

SmartFoxServer will load them automatically based on the zone configuration in `config.xml`.

### 5. Start the Server

Run the server by double-clicking:

```
start.bat
```

This is located in the root of the `SmartFoxServerPRO_1.6.6` folder. It changes into the `Server/` directory and launches `Server/start.bat`, which starts SmartFoxServer using the bundled JRE.

A console window will open. The server is ready when you see the startup messages without errors.

---

## Extension Files

| File | Description |
|---|---|
| `main.as` | Core extension, handles movement, chat, and main commands |
| `cocolani.as` | Main island/world logic |
| `home.as` | Player home/house logic |
| `gameManager.as` | Manages minigame sessions |
| `gamesRoom.as` | Games room handling |
| `battleGame1.as` | Battle minigame logic |
| `puzzle_handler.as` | Puzzle minigame logic |
| `raceController.as` | Race minigame logic |
| `jungle_temple.as` | Jungle Temple area logic |
| `admin.as` | Admin commands and moderation tools |

---

## Notes

- The server port is **9339** by default. Make sure no firewall is blocking it.
- The extensions are written in ActionScript 2 (server-side JS-like scripting used by SmartFoxServer).
- Database credentials are configured inside `config.xml` under the database connection section.
- This is for educational and preservation purposes only.
