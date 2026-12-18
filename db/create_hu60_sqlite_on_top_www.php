<?php
/**
 * SQLite3数据库初始化脚本（完整hu60数据库版本）
 * 生成hu60.db3文件，包含所有表、索引和初始数据
 */

$db_file = 'test.db3';

// 如果文件已存在，删除它
if (file_exists($db_file)) {
    unlink($db_file);
    echo "已删除旧的数据库文件。<br>";
}

// 创建SQLite3连接
try {
    $db = new SQLite3($db_file);
    echo "数据库文件创建成功：$db_file<br><br>";
} catch (Exception $e) {
    die("创建数据库失败：" . $e->getMessage());
}

// 定义所有表创建语句
$create_tables = array(
    "CREATE TABLE hu60_addin_chat_data (
        id INTEGER PRIMARY KEY,
        room TEXT NOT NULL,
        lid INTEGER NOT NULL,
        uid INTEGER NOT NULL,
        uname TEXT NOT NULL,
        content BLOB NOT NULL,
        time INTEGER NOT NULL,
        hidden INTEGER NOT NULL DEFAULT 0
    )",
    
    "CREATE TABLE hu60_addin_chat_list (
        id INTEGER PRIMARY KEY,
        name TEXT NOT NULL,
        ztime INTEGER NOT NULL
    )",
    
    "CREATE TABLE hu60_bbs_forum_meta (
        id INTEGER PRIMARY KEY,
        parent_id INTEGER NOT NULL,
        name TEXT NOT NULL,
        mtime INTEGER NOT NULL DEFAULT 0,
        notopic INTEGER NOT NULL DEFAULT 0
    )",
    
    "CREATE TABLE hu60_bbs_topic_content (
        id INTEGER PRIMARY KEY,
        topic_id INTEGER NOT NULL,
        ctime INTEGER NOT NULL,
        mtime INTEGER NOT NULL,
        content BLOB NOT NULL,
        uid INTEGER NOT NULL,
        reply_id INTEGER NOT NULL,
        floor INTEGER NOT NULL DEFAULT 0,
        locked INTEGER NOT NULL DEFAULT 0
    )",
    
    "CREATE TABLE hu60_bbs_topic_meta (
        id INTEGER PRIMARY KEY,
        content_id INTEGER NOT NULL,
        title TEXT NOT NULL,
        read_count INTEGER NOT NULL DEFAULT 0,
        uid INTEGER NOT NULL,
        ctime INTEGER NOT NULL,
        mtime INTEGER NOT NULL,
        level INTEGER NOT NULL DEFAULT 0,
        forum_id INTEGER NOT NULL,
        locked INTEGER NOT NULL DEFAULT 0
    )",
    
    "CREATE TABLE hu60_msg (
        id INTEGER PRIMARY KEY,
        touid INTEGER NOT NULL,
        byuid INTEGER NOT NULL,
        type INTEGER NOT NULL DEFAULT 1,
        isread INTEGER NOT NULL,
        content BLOB NOT NULL,
        ctime INTEGER NOT NULL,
        rtime INTEGER NOT NULL DEFAULT 0
    )",
    
    "CREATE TABLE hu60_speedtest (
        id INTEGER PRIMARY KEY,
        ip TEXT,
        tag TEXT,
        startTime INTEGER,
        endTime INTEGER,
        speed REAL,
        success INTEGER,
        errCode TEXT
    )",
    
    "CREATE TABLE hu60_token (
        id INTEGER PRIMARY KEY,
        lifetime INTEGER NOT NULL,
        token TEXT NOT NULL,
        uid INTEGER NOT NULL
    )",
    
    "CREATE TABLE hu60_user (
        uid INTEGER PRIMARY KEY,
        name TEXT NOT NULL,
        pass TEXT NOT NULL,
        sid TEXT NOT NULL,
        safety BLOB,
        regtime INTEGER NOT NULL,
        sidtime INTEGER NOT NULL,
        acctime INTEGER NOT NULL,
        info BLOB,
        mail TEXT,
        regphone TEXT,
        permission INTEGER NOT NULL DEFAULT 0,
        active INTEGER NOT NULL DEFAULT 0
    )"
);

// 定义所有索引创建语句
$create_indexes = array(
    // hu60_addin_chat_data 索引
    "CREATE INDEX idx_chat_data_room ON hu60_addin_chat_data(room)",
    "CREATE INDEX idx_chat_data_time ON hu60_addin_chat_data(time)",
    "CREATE INDEX idx_chat_data_room_time ON hu60_addin_chat_data(room, time)",
    "CREATE INDEX idx_chat_data_room_lid ON hu60_addin_chat_data(room, lid)",
    
    // hu60_addin_chat_list 索引
    "CREATE INDEX idx_chat_list_ztime ON hu60_addin_chat_list(ztime)",
    "CREATE INDEX idx_chat_list_name ON hu60_addin_chat_list(name)",
    
    // hu60_bbs_forum_meta 索引
    "CREATE INDEX idx_forum_meta_parent ON hu60_bbs_forum_meta(parent_id)",
    "CREATE INDEX idx_forum_meta_mtime ON hu60_bbs_forum_meta(mtime)",
    
    // hu60_bbs_topic_content 索引
    "CREATE INDEX idx_topic_content_topic ON hu60_bbs_topic_content(topic_id)",
    "CREATE INDEX idx_topic_content_reply ON hu60_bbs_topic_content(reply_id)",
    
    // hu60_bbs_topic_meta 索引
    "CREATE INDEX idx_topic_meta_level_ctime ON hu60_bbs_topic_meta(level, ctime)",
    "CREATE INDEX idx_topic_meta_level_mtime ON hu60_bbs_topic_meta(level, mtime)",
    "CREATE INDEX idx_topic_meta_lfctime ON hu60_bbs_topic_meta(level, forum_id, ctime)",
    "CREATE INDEX idx_topic_meta_lfmtime ON hu60_bbs_topic_meta(level, forum_id, mtime)",
    
    // hu60_msg 索引
    "CREATE INDEX idx_msg_touid ON hu60_msg(type, touid, isread, ctime)",
    "CREATE INDEX idx_msg_byuid ON hu60_msg(type, byuid, isread, ctime)",
    "CREATE INDEX idx_msg_chat ON hu60_msg(type, touid, byuid, ctime)",
    
    // hu60_speedtest 索引
    "CREATE INDEX idx_speedtest_tag ON hu60_speedtest(tag)",
    
    // hu60_token 索引
    "CREATE UNIQUE INDEX idx_token_unique ON hu60_token(token)",
    
    // hu60_user 索引
    "CREATE UNIQUE INDEX idx_user_name ON hu60_user(name)",
    "CREATE UNIQUE INDEX idx_user_sid ON hu60_user(sid)",
    "CREATE UNIQUE INDEX idx_user_mail ON hu60_user(mail)",
    "CREATE UNIQUE INDEX idx_user_regphone ON hu60_user(regphone)"
);

// 执行表创建
$success = 0;
$failed = 0;

echo "<strong>创建表...</strong><br>";
foreach ($create_tables as $sql) {
    if ($db->exec($sql)) {
        $success++;
        echo "✓ 表创建成功<br>";
    } else {
        $failed++;
        echo "✗ 表创建失败：" . $db->lastErrorMsg() . "<br>";
    }
}

echo "<br><strong>创建索引...</strong><br>";
$index_success = 0;
$index_failed = 0;

foreach ($create_indexes as $sql) {
    if ($db->exec($sql)) {
        $index_success++;
        echo "✓ 索引创建成功<br>";
    } else {
        $index_failed++;
        echo "✗ 索引创建失败：" . $db->lastErrorMsg() . "<br>";
    }
}

// 插入初始数据
echo "<br><strong>插入初始数据...</strong><br>";

$insert_sql = "INSERT INTO hu60_bbs_forum_meta (id, parent_id, name, mtime, notopic) 
              VALUES (NULL, 0, '畅所欲言', 1713848028, 0)";

if ($db->exec($insert_sql)) {
    echo "✓ 初始数据插入成功<br>";
} else {
    echo "✗ 初始数据插入失败：" . $db->lastErrorMsg() . "<br>";
}

$insert_sql = "INSERT INTO hu60_bbs_forum_meta (id, parent_id, name, mtime, notopic) 
              VALUES (NULL, 0, '虚假广告与诈骗分区', 1713848028, 0)";

if ($db->exec($insert_sql)) {
    echo "✓ 初始数据插入成功<br>";
} else {
    echo "✗ 初始数据插入失败：" . $db->lastErrorMsg() . "<br>";
}

// 关闭数据库连接
$db->close();

echo "<br><hr>";
echo "<strong>========== 创建完成 ==========</strong><br>";
echo "表创建成功：<strong>$success</strong> 个<br>";
echo "表创建失败：<strong>$failed</strong> 个<br>";
echo "索引创建成功：<strong>$index_success</strong> 个<br>";
echo "索引创建失败：<strong>$index_failed</strong> 个<br>";
echo "数据库文件位置：<code>" . realpath($db_file) . "</code><br>";
echo "<br><strong style='color:green;'>数据库已就绪，可以开始使用！</strong>";
?>

