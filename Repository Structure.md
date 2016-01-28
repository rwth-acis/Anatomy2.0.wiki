# Repository Structure

|root||||
|-|-|-|-
| `.git*↑` | all `git`-related files
| `applications↑` | external programs
|| `rayhunter↑` | program for rendering 3d-models and making snapshots
|| `auto_preview↑` | script that creates a preview-image from an x3d-model, using `rayhunter↑` → used during model-uploads
| `.bowerrc↑` | sets `bower`-directory to `src/external↑`
| `bower.json↑` | stores information about dependencies installed with `bower`
| `index.html↑` | redirects to `src/views/welcome.php↑`
| `LICENSE↑` | Apache License v2
| `README.md↑` | project description as seen on `github`
| `start_anatomy2.0.sh↑` | Linux script to start `php`-server and `mysql`-server
| `models↑` | see [Model Storage](./Model Storage)
|| `.gitkeep↑` | file to keep empty folder `models↑` in the `git`-repository
| `src↑` | website code
|| `config↑` | server-unique configuration
||| `config_placeholder.php↑` | template for `config.php↑`, see [Getting Started](./Getting Started)
|| `external↑` | external dependencies, installed via `bower`
|| `css↑` | stylesheets for the webpages
||| `editcourse.css↑` | stylesheet included in `/src/views/editcourse.php↑`
||| ... | ...
||| `style.css↑` | global stylesheet
|| `images↑` | global images
|| `js↑` | `javascript` sources
|| `php↑` | `php` logic sources
|| `view↑` | `php` graphical sources
|| `swf/x3dom.swf↑` | fallback for browsers that don't support WebGL
|| `widgets↑` | ROLE-widgets used in <http://role-sandbox.eu/>
||| `gallery_placeholder.xml↑` | template for `gallery.xml↑` widget
||| `showcase_placeholder↑` | template for `showcase.xml↑` widget

```
root
  .git*                  all git-related files
  applications           external programs
    rayhunter            program for rendering 3d-models and making snapshots
    auto_preview         script that creates a preview-image from an x3d-model, using rayhunter → used during model-uploads
  .bowerrc               sets bower-directory to src/external
  bower.json             stores information about dependencies installed with bower
  index.html             redirects to src/views/welcome.php
  LICENSE                Apache License v2
  README.md              project description as seen on github
  start_anatomy2.0.sh    Linux script to start php-server and mysql-server
  models                 see [Model Storage](./Model Storage)
    .gitkeep             file to keep empty folder models in the git-repository
  src                    website code
  config                 server-unique configuration
    config_placeholder.php  template for config.php, see [Getting Started](./Getting Started)
  external               external dependencies, installed via bower
  css                    stylesheets for the webpages
    editcourse.css       stylesheet included in /src/views/editcourse.php
    style.css            global stylesheet
  images                 global images
  js                     javascript sources
  php                    php logic sources
  view                   php graphical sources
  swf/x3dom.swf          fallback for browsers that don't support WebGL
  widgets                ROLE-widgets used in <http://role-sandbox.eu/>
    gallery_placeholder.xml template for gallery.xml widget
    showcase_placeholder    template for showcase.xml widget
```
