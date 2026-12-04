USE pixora;

-- ── Templates ──
INSERT INTO templates (name, photo_count, config_json, preview_image, frame_image, is_premium, is_active) VALUES

('Korean Pink', 2,
 '{"name":"Korean Pink 2","photoCount":2,"canvasWidth":600,"canvasHeight":1400,"backgroundColor":"#fff0f8","slots":[{"x":60,"y":100,"width":480,"height":520},{"x":60,"y":660,"width":480,"height":520}],"text":{"x":300,"y":1250,"fontSize":32,"color":"#FF9BD2","fontFamily":"Dancing Script","default":"Pixora \u2728","textAlign":"center"}}',
 'assets/images/default_preview.php?name=Korean+Pink&count=2', null, 0, 1),

('Dreamy Purple', 3,
 '{"name":"Dreamy Purple 3","photoCount":3,"canvasWidth":600,"canvasHeight":1800,"backgroundColor":"#f5f0ff","slots":[{"x":60,"y":80,"width":480,"height":460},{"x":60,"y":580,"width":480,"height":460},{"x":60,"y":1080,"width":480,"height":460}],"text":{"x":300,"y":1620,"fontSize":30,"color":"#C084FC","fontFamily":"Pacifico","default":"Dream Big \u2728","textAlign":"center"}}',
 'assets/images/default_preview.php?name=Dreamy+Purple&count=3', null, 0, 1),

('Classic Strip', 4,
 '{"name":"Classic Strip 4","photoCount":4,"canvasWidth":600,"canvasHeight":2200,"backgroundColor":"#ffffff","slots":[{"x":60,"y":80,"width":480,"height":420},{"x":60,"y":540,"width":480,"height":420},{"x":60,"y":1000,"width":480,"height":420},{"x":60,"y":1460,"width":480,"height":420}],"text":{"x":300,"y":2020,"fontSize":36,"color":"#1E293B","fontFamily":"Fredoka","default":"Best Memories \ud83d\udcf8","textAlign":"center"}}',
 'assets/images/default_preview.php?name=Classic+Strip&count=4', null, 0, 1),

('Aesthetic Grid', 4,
 '{"name":"Aesthetic Grid 4","photoCount":4,"canvasWidth":600,"canvasHeight":1300,"backgroundColor":"#fef9ff","slots":[{"x":30,"y":30,"width":255,"height":255},{"x":315,"y":30,"width":255,"height":255},{"x":30,"y":315,"width":255,"height":255},{"x":315,"y":315,"width":255,"height":255}],"text":{"x":300,"y":640,"fontSize":32,"color":"#FF9BD2","fontFamily":"Outfit","default":"Mood \u2728","textAlign":"center"}}',
 'assets/images/default_preview.php?name=Aesthetic+Grid&count=4', null, 0, 1);

-- ── Stickers (placeholder paths - upload real PNGs via Admin Panel) ──
INSERT INTO stickers (name, category, image_path, is_premium) VALUES
('Heart Pink',   'heart',   'assets/stickers/heart/heart-pink.png',    0),
('Heart Red',    'heart',   'assets/stickers/heart/heart-red.png',      0),
('Ribbon Pink',  'ribbon',  'assets/stickers/ribbon/ribbon-pink.png',   0),
('Star Gold',    'star',    'assets/stickers/star/star-gold.png',       0),
('Sparkle',      'sparkle', 'assets/stickers/sparkle/sparkle.png',      0),
('Flower Daisy', 'flower',  'assets/stickers/flower/daisy.png',         0),
('Doodle Arrow', 'doodle',  'assets/stickers/doodle/arrow.png',         0),
('Retro Sun',    'retro',   'assets/stickers/retro/sun.png',            0),
('Cyber Bolt',   'cyber',   'assets/stickers/cyber/bolt.png',           1);
