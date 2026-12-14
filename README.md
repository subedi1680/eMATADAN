# eMATADAN

A practice election for a club representative. Manage a fictional candidate list, cast one ballot and see how it changes the count.

**[Live demo](https://ematadan.onrender.com/)** · [Case study](https://www.subedirajan.com.np/projects/ematadan/)

![PHP](https://img.shields.io/badge/PHP-252943?style=flat&logo=php&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-252943?style=flat&logo=mysql&logoColor=white) ![JavaScript](https://img.shields.io/badge/JavaScript-252943?style=flat&logo=javascript&logoColor=white) ![CSS](https://img.shields.io/badge/CSS-252943?style=flat&logo=css&logoColor=white)

![Practice election overview](docs/screenshots/ematadan-home.webp)

## Try it

1. Open the ballot and choose a candidate.
2. Confirm your vote and compare totals and percentages.
3. Reset the election to try a different outcome.

Each visitor gets a disposable practice election in a PHP session. No account or ID is needed. If the free server is asleep, [open with startup status](https://www.subedirajan.com.np/demos/ematadan/).

| Practice ballot | Election results |
| --- | --- |
| ![Practice ballot](docs/screenshots/ematadan-ballot.webp) | ![Election results](docs/screenshots/ematadan-results.webp) |

## Run the guest demo

With PHP 8.3 installed, run this from the repository root.

```sh
php -S 127.0.0.1:5193 -t hosted
```

Open [the local demo](http://127.0.0.1:5193/). The Dockerfile also serves only the `hosted/` directory.

The original college project uses PHP and MySQL. The guest version runs without a database and keeps practice data separate from the original app. Use fictional candidates only. This educational demo is unsuitable for real elections.
