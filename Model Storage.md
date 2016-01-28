
## Model Storage

The following directory structure must be followed when uploading models:

```
models
  [MODEL UNIQUE ID]
    [MODEL UNIQUE ID].x3d
    textures
      texture_1.jpg
      texture_2.jpg
      ...
```

`[MODEL UNIQUE ID]` is the ID given to the model by the database-server.

Textures can keep their names, however they must be stored in the `textures` folder of the model and references of the x3dom file must be set accordingly.

Example

```
models
  1
    1.x3dom
    textures
      texture_1.jpg
      texture_2.jpg
  2
    2.x3dom
    textures
      texture.jpg
```
