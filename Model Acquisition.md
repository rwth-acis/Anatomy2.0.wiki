# Summary
### scanning and uploading a 3D-model

- acquire scan
	- setup scanner
	- start `OPTOCAT`
	- initialize project
	- carry out sufficient scans
		- holes may remain to a certain size they will be auto-filled in surface-reconstruction
		- less scans will result in better program and total performance
	- delete unneded parts
	- auto-align scans
	- merge & export
- reconstruct surface
    - pre-processing in `Blender` if needed
    - filtering in `Meshlab`/`meshlabserver`, esp. using "Poisson"-surface reconstruction
    - OR processing with command line tool `meshfix`
- mesh-simplification for faster further processing
	- "Quadric Edge Collapsion" in `Meshlab`/`meshlabserver`
- transfer vertex-colour to simplified mesh in `Meshlab`/`meshlabserver` for easier and faster further processing
- uv-map the mesh in `Meshlab`/`meshlabserver`
	- "Iso-Parametrization" and "Build Atlas fom Iso", if model is smooth and relatively small
	- "Trivial per-Triangle" else
- take photos of the model optimally covering the whole surface
	- inner chambers with small openings require many photos
	- unimportant areas may remain uncovered, they can be smeared afterwards
	- shadows result in dark regions in the endresult that may only be removed with extra-effort
- create compressed version of photos if they are many and large-sized for faster further processing in `Meshlab`
- align the photos to the model in `Meshlab`
	- unfitting alignment will result in black (or white) edges in the result coming from the images' background-color
- project the original photos to the model in `Meshlab`, creating a "png"-texture
- compose the single parts if the model consists of several ones
	- Place in `Meshlab` and "freeze" coordinates
	- export every part to `x3d`
	- import all parts in `Blende`
	- export whole model to `x3d`
- post-process texture in `Blender`-paint mode ("Smearing")
- adapt single parts' colours to each other if model consists of several parts
	- e.g. in `photoshop`
- compress the model for the webview
	- save texture as "jpg"
- create custom thumbnail
- upload to ".../3Drepository" and ".../Anatomy2.0" via upload-form

#### example model file-pipeline

OPTOCAT internal
merge → "./0 import/jaw#optocat.ply" (vertex-coloured)
surface → "./1 surface/jaw#optocat#blender#poisson_8,10.ply"
compress → "./2 compress/...0#decimate_20k.ply" (vertex-coloured)
uv-map → "./3 uv-map/...k#uv_triangle.ply"
project → "./4 texture/...e#tex.ply"
placing → "./5 compose/...x#freezed.ply"
merging → "./5 compose/composed.x3d"

