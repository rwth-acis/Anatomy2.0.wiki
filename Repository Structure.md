# Repository Structure

|root||||
|---|---|---|---
| `.git*↑` | all `git`-related files
| `applications↑` | external programs
|| `rayhunter↑` | [Model Storage](./Model Storage#Upload)
|| `auto_preview↑` | [Model Storage](./Model Storage)
| `.bowerrc↑` | sets `bower`-directory to `src/external↑`
| `bower.json↑` | stores information about dependencies installed with `bower`
| `index.html↑` | redirects to `src/views/welcome.php↑`
| `LICENSE↑` | Apache License v2
| `README.md↑` | project description as seen on `github`
| `start_anatomy2.0.sh↑` | Linux script to start `php`-server and `mysql`-server
| `models↑` | [Model Storage](./Model Storage)
|| `.gitkeep↑` | file to keep empty folder `models↑` in the `git`-repository
| `src↑` | website code
|| `config↑` | server-unique configuration
||| `config_placeholder.php↑` | template for `config.php↑`, see [Getting Started](./Getting Started)
|| `external↑` | external dependencies, installed via `bower`
|| `css↑` | stylesheets for the webpages
||| `editcourse.css↑` | stylesheet included in `/src/views/editcourse.php↑`
||| `upload.css↑` | [Model Storage](./Model Storage)
||| ... | ...
||| `style.css↑` | global stylesheet
|| `images↑` | global images
|| `js↑` | `javascript` sources
||| `upload.js↑` | [Model Storage](./Model Storage)
|| `php↑` | `php` logic sources
||| `upload_script.php↑` | [Model Storage](./Model Storage)
|| `views↑` | `php` graphical sources
||| `upload.php↑` | [Model Storage](./Model Storage)
||| `upload_content.php↑` | [Model Storage](./Model Storage)
||| `success.php↑` | [Model Storage](./Model Storage)
||| `error.php↑` | [Model Storage](./Model Storage)
|| `swf/x3dom.swf↑` | fallback for browsers that don't support WebGL
|| `widgets↑` | ROLE-widgets used in <http://role-sandbox.eu/>
||| `gallery_placeholder.xml↑` | template for `gallery.xml↑` widget
||| `showcase_placeholder↑` | template for `showcase.xml↑` widget
