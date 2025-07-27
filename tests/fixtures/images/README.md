# Test Images Directory

This directory should contain sample images for testing the photo upload functionality.

## Required Files
- `sample-photo.jpg` - A sample JPEG image for testing
- `sample-photo.png` - A sample PNG image for testing
- `invalid-file.txt` - A text file for testing invalid uploads

## Creating Test Images

You can create simple test images using ImageMagick:

```bash
# Create a simple JPEG test image
convert -size 100x100 xc:blue sample-photo.jpg

# Create a simple PNG test image  
convert -size 100x100 xc:red sample-photo.png

# Create an invalid file
echo "This is not an image" > invalid-file.txt
```

Or download sample images from:
- https://picsum.photos/200/300 (save as sample-photo.jpg)
- https://via.placeholder.com/150 (save as sample-photo.png)