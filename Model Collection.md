[TOC]

## Model Storage

The following directory structure must be followed when uploading models:

/
- models
  - MODEL UNIQUE ID]
    - [MODEL UNIQUE ID].x3d
    - preview
      - [MODEL UNIQUE ID].png
    - textures
      - texture_1.jpg
      - texture_2.jpg

`[MODEL UNIQUE ID]` is the ID given to the model by the database-server.

Textures can keep their names, however they must be stored in the `textures` folder of the model and references of the x3dom file must be set accordingly.

Example

/
- models
  - 1
    - 1.x3dom
    - preview
      - 1.png
    - textures
      - texture_1.jpg
      - texture_2.jpg
  - 2
    - 2.x3dom
    - preview
      - 2.png
    - textures
      - texture.jpg

## Upload

New models are added during upload. The code for uploading is

/ https://github.com/rwth-acis/Anatomy2.0/blob/f696d/
- applications
  - rayhunter | program for rendering 3d-models and making snapshots
  - auto_preview | script that creates a preview-image from an x3d-model, using `rayhunter↑`
- src
  - views
    - upload.php | upload window, containing either `upload_content.php↑` or `not_authorized.php↑`, see …
    - upload_content.php | `html`-form with inputs
    - success.php | shown when upload succeded
    - error.php | shown when upload failed
  - php
    - upload_script.php | script that saves the uploaded model according to above mentioned structure and in the database
  - external
    - jquery-form | [↖](http://jquery.malsup.com/form/) `ajax`-upload form including progressbar
    - parsleyjs | [↖](http://parsleyjs.org/) input-validation  
  - js
    - uplaod.js | input validation and progressbar
  - css
    - upload.css


## Database Entry

Modelinformation is stored in the `sql`-table `models` with following attributes per model:

|||
|---|---|
| `id`¹ | unique
| `name` | e.g. "Temple of Cerere"
| `description` | e.g. "The bones of a foot"
| `classification` | choice, e.g. "Medicine"
| `upload_date`¹ | e.g. "2016-01-28 17:05:10"
| `size`¹ | size in bytes
| `data_url`¹ | e.g. `models/174/174.x3d↑`
| `preview_url`¹ | e.g. `models/174/preview/174.png↑`
| `uploaded_by`¹ | user id
|| ¹automatically generated

## Gallery

/ https://github.com/rwth-acis/Anatomy2.0/blob/f696d/src
- views
  - overview.php | shows all available models with thumbnails
  - gallery.php | same as `overview.php↑`, only in `role`
- php
  - tools.php | script for creating the thumbnail-list
- js
  - overview-widget.js | propagation of selection to `showcase.xml↑`-widget in `role`
- widgets
  - gallery.xml | `role`-wrapper for `overview.php↑`
  - gallery_placeholder.xml | template for `gallery.xml↑`
