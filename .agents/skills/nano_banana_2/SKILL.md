---
name: Nano Banana 2 Image Generation
description: Generate high-quality images using the Nano Banana 2 model via KIE AI API.
---

# Nano Banana 2 Image Generation Skill

You have the ability to generate amazing, high-quality images using the Nano Banana 2 model through the KIE AI API. 

## How to use:
1. When the user asks you to generate an image (and specifically mentions Nano Banana or you want to provide a very high-quality image), you can use this skill.
2. Create a JSON file in the project's root `storage/app/` or any temporary directory containing the prompt. Example `prompt_payload.json`:
```json
{
  "prompt": "Your highly detailed image generation prompt here, e.g. cinematic lighting, 8k, raw photo, etc.",
  "api_parameters": {
    "aspect_ratio": "16:9",
    "resolution": "4K",
    "output_format": "jpg"
  }
}
```
3. Run the python script to generate the image:
```bash
python .agents/skills/nano_banana_2/scripts/generate_kie.py path/to/prompt_payload.json path/to/generated_image.webp
```
4. Wait for the command to finish. If successful, embed the generated image in your response using markdown: `![Generated Image](file:///absolute/path/to/generated_image.webp)`
