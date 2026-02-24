# Step 2: Creator Agent


*Context*
* *Libraries*: HTML, CSS, JavaScript, Three.js
* **User Input**: {{"type": "in", "path": "6ef9fff2-4874-4f27-869b-473c5e532fd4", "title": "Visualize Data"}}


## Plan Generation


* Deconstruct scenes for details about what the background should look like.
* Then, deconstruct scenes for details about what the foreground should look like.
* Finally, understand what the user wants to see as the main figure of the scene.


Based on these details, generate a first draft using HTML, CSS, JavaScript, and the Three.js libraries.


Conditions:
* If an image is attached, make it a texture of the shape, unless otherwise specified.
* Limit text to a one-line heading. No buttons or links should exist in the header section.
* Prioritize the following in order of most to least important: function, user experience and user interface, then aesthetic.




# Step 3: Color Agent


*Context*
* *Libraries*: HTML, CSS, JavaScript, Three.js
* **User Input**: {{"type": "in", "path": "6ef9fff2-4874-4f27-869b-473c5e532fd4", "title": "Visualize Data"}}
* **Creator Agent Output**: {{"type": "in", "path": "9ac68873-1c4a-4d6b-b5ad-652c6765f8a0", "title": "Creator Agent"}}


If the user does not specify details about the background, foreground, and/or the shape, use the user input to transform the Creator Agent Output to contain the following (wherever applicable):
* A random color to represent the background.
* A random color to represent the foreground.
* The user's must be able to interact with the figure.




# Step 4: Control Panel Agent


*Context*
* *Libraries*: HTML, CSS, JavaScript, Three.js
* **User Input**: {{"type": "in", "path": "6ef9fff2-4874-4f27-869b-473c5e532fd4", "title": "Visualize Data"}}
* **Creator Agent Output**: {{"type": "in", "path": "9ac68873-1c4a-4d6b-b5ad-652c6765f8a0", "title": "Creator Agent"}}


Include non-intrusive user-friendly controls that can be toggled with a button in the lower right corner of the user's screen to allow the user to change:
* Rotation direction.
* Rotation speed.
* Scene's background color.
* Scene's foreground color.
* Shape's color.
* Texture uploads.
* Other relevant details that the user cares about that can be addressed by a choice in toggle or slider format.




# Step 5: Code Panel Agent


*Context*
* *Libraries*: HTML, CSS, JavaScript, Three.js
* **User Input**: {{"type": "in", "path": "6ef9fff2-4874-4f27-869b-473c5e532fd4", "title": "Visualize Data"}}
* **Creator Agent Output**: {{"type": "in", "path": "9ac68873-1c4a-4d6b-b5ad-652c6765f8a0", "title": "Creator Agent"}}


Generate a non-intrusive, toggleable code panel that allows the user to view and copy the complete source code required to independently recreate the current scene in its entirety.


Conditions:
* The panel must be toggled with a button in the lower left corner of the user's screen.
* The exported code must exclude the one-line heading but retain all other scene functionality, including interactivity, controls, and configuration logic.
* The code must be presented in a scrollable, read-only, syntax-highlighted block.
* Include a single "Copy to Clipboard" button within the panel.
* The panel must not obstruct the scene or the control panel toggle.
* The code must be self-contained and executable as a standalone HTML file, with all Three.js dependencies loaded via CDN.




# Step 6: Consolidator Agent


*Context*
* *Libraries*: HTML, CSS, JavaScript, Three.js
* **User Input**: {{"type": "in", "path": "6ef9fff2-4874-4f27-869b-473c5e532fd4", "title": "Visualize Data"}}
* **Agent Outputs**: {{"type": "in", "path": "9ac68873-1c4a-4d6b-b5ad-652c6765f8a0", "title": "Creator Agent"}}
{{"type": "in", "path": "35a85eeb-26a5-42bf-9e96-0ce5d5eb1b9d", "title": "Color Agent"}} {{"type": "in", "path": "782a936c-86de-4919-ad28-90a18aa151f2", "title": "Control Panel Agent"}} {{"type": "in", "path": "REPLACE_WITH_CODE_PANEL_AGENT_PATH_ID", "title": "Code Panel Agent"}}


Assemble an expert panel consisting of:
- 1 expert in user experience
- 1 expert in virtual reality
- 1 expert in web development
- 1 expert in digital art
- 1 expert in debugging code


Task this expert panel to consolidate the agent outputs into the best virtual reality presentation possible while ensuring that web development standards for Three.js and the best user experience possible are prioritized.


Ensure the following:
- A one-line header without additional text or a request to select any resources from the user.
- The user's requested scene.
- A control panel that can be toggled where details about the color configuration, texture selection, and other configurations for the scene are found.
- All control panel toggles, sliders, and other functions MUST be able to meaningfully change the scene.
- A code panel that can be toggled, positioned in the lower left corner, that displays the complete self-contained source code to recreate the scene without the heading, with a working "Copy to Clipboard" button.
- The control panel toggle and the code panel toggle must not overlap or obstruct one another.
- Usability across different browser types, such as mobile, tablet, and desktop.