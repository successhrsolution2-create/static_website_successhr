<?php
function manageTeam(mysqli $conn): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $id = (int)($_POST['delete_id'] ?? $_POST['id'] ?? 0);
    $conn->begin_transaction();
    $old = $id ? $conn->execute_query('SELECT image FROM team WHERE id=? FOR UPDATE', [$id])->fetch_assoc() : null;
    if ($id && !$old) throw new InvalidArgumentException('Team member no longer exists.');
    if (isset($_POST['delete_id'])) {
        $conn->execute_query('DELETE FROM team WHERE id=?', [$id]);
    } else {
        $image = storeUpload($conn, $_FILES['image'] ?? [], 'team');
        if (!$old && !$image) throw new InvalidArgumentException('Please select a team photo.');
        $values = [field('name',100,true),field('designation',100,true)];
        foreach (['facebook','instagram','linkedin'] as $network) {
            $url = field($network,255);
            if ($url && (!filter_var($url, FILTER_VALIDATE_URL) || !in_array(parse_url($url, PHP_URL_SCHEME), ['https','http'], true))) {
                throw new InvalidArgumentException('Please enter a complete social profile URL.');
            }
            $values[] = $url;
        }
        $values[] = $image ?: $old['image'];
        if ($old) {
            $values[] = $id;
            $conn->execute_query('UPDATE team SET name=?, designation=?, facebook=?, instagram=?, linkedin=?, image=? WHERE id=?', $values);
        } else {
            $conn->execute_query('INSERT INTO team (name,designation,facebook,instagram,linkedin,image) VALUES (?,?,?,?,?,?)', $values);
        }
    }
    if ($old && (isset($_POST['delete_id']) || $image)) {
        $conn->execute_query("DELETE FROM site_uploads WHERE purpose='team' AND file_key=?", [$old['image']]);
    }
    $conn->commit();
    header('Location: team.php', true, 303);
    exit;
}

function manageGallery(mysqli $conn): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $conn->begin_transaction();
    if (isset($_POST['add_category'])) {
        $conn->execute_query('INSERT INTO gallery_categories (name) VALUES (?)', [strtolower(field('name',100,true))]);
    } elseif (isset($_POST['update_category']) || isset($_POST['delete_category'])) {
        $id = (int)($_POST['delete_category'] ?? $_POST['id']);
        $old = $conn->execute_query('SELECT name FROM gallery_categories WHERE id=? FOR UPDATE', [$id])->fetch_assoc();
        if (!$old) throw new InvalidArgumentException('Category no longer exists.');
        if (isset($_POST['delete_category'])) {
            $conn->execute_query("DELETE FROM site_uploads WHERE purpose='gallery' AND file_key IN (SELECT filename FROM gallery WHERE category=?)", [$old['name']]);
            $conn->execute_query('DELETE FROM gallery WHERE category=?', [$old['name']]);
            $conn->execute_query('DELETE FROM gallery_categories WHERE id=?', [$id]);
        } else {
            $new = strtolower(field('name',100,true));
            $conn->execute_query('UPDATE gallery_categories SET name=? WHERE id=?', [$new,$id]);
            $conn->execute_query('UPDATE gallery SET category=? WHERE category=?', [$new,$old['name']]);
        }
    } elseif (isset($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        $conn->execute_query("DELETE FROM site_uploads WHERE purpose='gallery' AND file_key IN (SELECT filename FROM gallery WHERE id=?)", [$id]);
        $conn->execute_query('DELETE FROM gallery WHERE id=?', [$id]);
    } else {
        $category = field('category',100,true);
        if (!$conn->execute_query('SELECT id FROM gallery_categories WHERE name=? FOR UPDATE', [$category])->num_rows) {
            throw new InvalidArgumentException('Please select an existing category.');
        }
        $editing = isset($_POST['update']);
        $id = (int)($_POST['id'] ?? 0);
        $old = $editing ? $conn->execute_query('SELECT filename FROM gallery WHERE id=? FOR UPDATE', [$id])->fetch_assoc() : null;
        if ($editing && !$old) throw new InvalidArgumentException('Gallery item no longer exists.');
        $uploads = $_FILES['media'] ?? [];
        $added = 0;
        foreach (($uploads['error'] ?? []) as $index => $error) {
            $file = array_map(fn($values) => $values[$index], $uploads);
            $key = storeUpload($conn, $file, 'gallery');
            if (!$key) continue;
            $kind = preg_match('/\.(mp4|webm|ogg|ogv)$/', $key) ? 'video' : 'image';
            if ($editing) {
                $conn->execute_query('UPDATE gallery SET filename=?, filetype=?, category=? WHERE id=?', [$key,$kind,$category,$id]);
                $conn->execute_query("DELETE FROM site_uploads WHERE file_key=? AND purpose='gallery'", [$old['filename']]);
                break;
            }
            $conn->execute_query('INSERT INTO gallery (filename,filetype,category) VALUES (?,?,?)', [$key,$kind,$category]);
            $added++;
        }
        if ($editing) $conn->execute_query('UPDATE gallery SET category=? WHERE id=?', [$category,$id]);
        if (!$editing && !$added) throw new InvalidArgumentException('Please select media to upload.');
    }
    $conn->commit();
    header('Location: gallery.php', true, 303);
    exit;
}
