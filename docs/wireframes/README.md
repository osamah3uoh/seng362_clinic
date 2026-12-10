# Wireframe Assets

This folder contains the real wireframes for the clinic booking project.

- `svg/` has nine editable frames: seven desktop screens at 1440 x 900 and two mobile screens at 390 x 844.
- `svg/figma-board.svg` is one board with all nine frames and their labels.
- `png/` has the previews used in the project report.
- `png/08-responsive.png` combines the two mobile frames.

## Import into Figma

1. Open Figma and create a new design file.
2. Drag `svg/figma-board.svg` onto the canvas to import the full board, or drag any single file from `svg/` to import one frame.
3. The frames stay editable because Figma imports the SVG text and shapes as vector layers.
4. Rename the frames in Figma if needed. The suggested names are already used as file names and labels.

## Rebuild the assets

The SVGs are generated from `tools/build_wireframes.js`. The PNG previews are rendered from the SVGs with headless Chrome. The report builder reads `docs/wireframes.md`, which includes the PNG previews.
