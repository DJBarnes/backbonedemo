<img src="images/BackboneJS.png" alt="Backbone Demo" />

Backbone Demo
=============

Backbone Demo is a small client side web application to demonstrate how to use backbone.js

A [working demo](https://backbonedemo.barnesbrothers.net) of the main branch is available.
It's wired up to an actual database, which goes back to the starting data every night.

The demo was written in 2013, and updated in 2026 to current versions of jQuery, Underscore,
Backbone and Slim. The original 2013 code is kept on the `legacy-` branches (see Branches below).

#### Features

* Single Page Application.
* Built using backbone.js
* Uses AJAX to make all server requests.
* Utilizes a RESTful server side using [Slim Php](https://www.slimframework.com/).

#### Resources

Inspiration for this demo as well as some pieces of code were used from another backbone demo.

* Backbone.js Wine Cellar Tutorial by Christophe Coenraets
  * Link removed as it appears to no longer exist on the internet.

Branches
--------
Each branch sets a milestone for the project. Because of this design, it
is possible to switch the branch on github, and download the project at
any specific point in time as it was developed. It is also possible to
do a comparison between branches on github to see what changed from one
branch to the next. Below is a description of each branch.

Each part is one commit on top of the part before it, so comparing two
neighbouring parts shows exactly what that step adds. The original 2013
parts are on branches of the same name with `legacy-` in front (for example
`legacy-part1html`), and the original master is `legacy-master`.

#### Part1Html

[Part1Html](https://github.com/DJBarnes/backbonedemo/tree/part1html) is the core starting point of the application. The basic
file structure of the project is setup, as well as some boilerplate for
project. For everyone who wants to build this app from the ground up,
part 1 is as good a place to start as any.

#### Part2Util

[Part2Util](https://github.com/DJBarnes/backbonedemo/tree/part2util) adds a utility class that is borrowed from Christophe
Coenraets, and his Backbone.js Wine Cellar Tutorial. The main purpose of the util.js file is to allow the loading of the templates that will be used to insert dynamic content into the DOM.

#### Part3Header

[Part3Header](https://github.com/DJBarnes/backbonedemo/tree/part3header) adds some backbone views, and a backbone router. It
demonstrates the process of retriving a template, adding it to a view,
and then rendering the view into the DOM. Although there is no data
coming from the server side as of yet, understanding what is going on
with how the router handles routes, and how the view gets created, and
inserted into the DOM is a key concept that should be understood before
moving on to the next part where data is added.

#### Part4Data

[Part4Data](https://github.com/DJBarnes/backbonedemo/tree/part4data) adds the Slim server side (`api/`) and fills out the getData
function in the main.js. It has two
parts to it. The first is using jQuery to fetch data from the server,
and then diplaying it inside the content area of the page as raw JSON.
The second part requires you to comment out the entire getData function
in main.js, and uncomment the currently commented parts of main.js.
Essentially you will be adding some lines to the list function, and
replacing the uncommented portion of the getData function with the
commented portion. Making these changes will not change the output, but
will take advantage of the Backbone models, collections, and fetch
method.

#### Part5Table

[Part5Table](https://github.com/DJBarnes/backbonedemo/tree/part5table) Makes two new views that are used to turn the data
portion into something nice to read. It will take the raw JSON data, and
use a template, along with the two new views to put the data into a nice
table in the content area.

#### Part6Edit

[Part6Edit](https://github.com/DJBarnes/backbonedemo/tree/part6edit) adds the ability to edit the information for a specific
item in the list. It does not however allow the user to update the
changes they make. It only adds an editable view that will be used to
allow updating. There is some restructuring that occurs in the app to
ensure that the animation works properly, as well as make sure that
there are no zombie views left over. Take care when working through this
part to note all of the changes in all of the files that may change.

#### Part7Update

[Part7Update](https://github.com/DJBarnes/backbonedemo/tree/part7update) finishes the edit and update functionality by allowing
the user to save the changes that they make to an item. The server side
checks the values before saving them.

#### Part8Auth

[Part8Auth](https://github.com/DJBarnes/backbonedemo/tree/part8auth) adds logging in. The original 2013 version of this part was
never finished; this one is. The server side keeps the login in its
session and checks the password against a hashed copy in the database,
the app asks the server whether it's logged in before showing the items,
and there's a Logout link in the header. The main branch is this part,
plus the files for running the demo in Docker.

The demo user is `admin`, with the password set by `BACKBONEDEMO_DEMO_PASSWORD`
(`password` unless you set it).

Installation
------------

You need PHP 8.3 or newer with SQLite (most PHP installs have it) and
[Composer](https://getcomposer.org). Clone the project, or select the branch you would like to
start at, and use the download as zip option to get the project at that stage.

```bash
$ git clone https://github.com/DJBarnes/backbonedemo.git
$ cd backbonedemo
$ composer install
$ php -S 127.0.0.1:8000 dev-server.php
```

Then open http://127.0.0.1:8000. Parts 1 to 3 have no server side, so
`composer install` isn't needed for them.

The database is SQLite, so there's nothing to set up: the first request to
the API creates `data/backbonedemo.sqlite` from `api/backbonedemo.sql`.
`php api/reset.php` puts it back to the starting data.

## Database Information

There is one table of items (and from part 8, the users):

#### item

| Field               | Type             | Null | Key | Default             | Extra          |
|---------------------|------------------|------|-----|---------------------|----------------|
| id                  | integer          | NO   | PRI | NULL                | auto_increment |
| name                | varchar(15)      | NO   |     | NULL                |                |
| description         | varchar(55)      | NO   |     | NULL                |                |
| quantity            | integer (0-999)  | NO   |     | NULL                |                |

## Docker (main branch)

```sh
cp .env.docker.example .env
docker compose up -d --build  # http://127.0.0.1:8015
```

Three containers, all with read-only file systems: **web** (nginx, serving the
page, scripts and templates and passing `/api/` to `app`), **app** (PHP-FPM
running the Slim API), and **scheduler** (the nightly reset, when
`BACKBONEDEMO_NIGHTLY_RESET=true`). The database is in the `data` volume.

On the server (ubombtu) it lives in `~/docker/backbonedemo`, and nginx on
the host serves https://backbonedemo.barnesbrothers.net, proxying to
`127.0.0.1:8015`. To update it after pushing changes:
`cd ~/docker/backbonedemo && git pull && sudo docker compose up -d --build`.

What changed in 2026
--------------------

* jQuery 3.7, Underscore 1.13 and Backbone 1.6, kept in `js/libs/` instead of
  loaded from CDNs (the CDN links always gave the newest version, which can
  break an old tutorial).
* The server side is Slim 4 (installed with Composer) and SQLite instead of
  Slim 2 and MySQL, and it checks the values it's sent.
* The templates escape the values they show (`<%-` instead of `<%=`), so an
  item's name can't put a script into the page.
* jQuery's `.success()` is now `.done()`, and a failed save shows the
  server's reason and keeps the details open.

Issues
------

This demo is in no way the defacto guide on how to use backbone.js, and
makes no attempt to be that. It does a great job of showing some of the
key features of the framework without using very many additional libraries.
Care has been taken to ensure that there are no zombie views and events
running around, however because this is very much a work in progress,
this demo is not perfect.

Development
-----------

* This is the current Documentation.
* Source hosted at [GitHub](https://github.com/DJBarnes/backbonedemo).

#### Author

[David Barnes](https://github.com/DJBarnes)
