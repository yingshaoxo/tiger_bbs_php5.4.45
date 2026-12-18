<?php
try {
    $tpl = $PAGE->start();
    $USER->start($tpl);
    $bbs = new bbs($USER);

    //获取帖子id
    $tid = (int)$PAGE->ext[0];
    $tpl->assign('topicId', $tid);

    //获取论坛id
    $fid = $bbs->findTopicForum($tid)[0];
    $tpl->assign('fid', $fid);

    //读取父版块信息
    $fIndex = $bbs->fatherForumMeta($fid, 'id,name,parent_id,notopic');
    $tpl->assign('fName', $fIndex[count($fIndex) - 1]['name']);
    $tpl->assign('fIndex', $fIndex);

    //获取内容id
    $cid = (int)$PAGE->ext[1];
    $tpl->assign('contentId', $cid);

    //读取帖子元信息
    $tMeta = $bbs->topicMeta($tid, 'title,uid,content_id,locked', 'WHERE id=?', $fid);

    if (!$tMeta) {
        throw new bbsException('帖子 id=' . $tid . ' 不存在！', 2404);
    }

    $tpl->assign('tMeta', $tMeta);

    //读取楼层内容
    $tContent = $bbs->topicContent($cid, 'content,uid,topic_id,floor,locked');

    $selfDel = ($tContent['uid'] == $USER->uid);
    $tpl->assign('selfDel', $selfDel);

    if (!$tContent) {
        throw new bbsException('楼层不存在！', 3404);
    }

    if ($tContent['locked']) {
        throw new bbsException('楼层已锁定，不能删除！', 3403);
    }

    $tpl->assign('tContent', $tContent);

    if ($tContent['topic_id'] != $tid)
        throw new bbsException('不能删除其他帖子的楼层！', 3403);

    //楼层编辑权限检查
    $bbs->canDel($tContent['uid']);

    //是否删除标题
    $delTitle = ($tMeta['content_id'] == $cid);

    $ubbP = new ubbParser();
    $tpl->assign('ubb', $ubb);

    //echo $fid;
    $bbs->db->update('bbs_topic_meta', 'forum_id=? WHERE title=?', 2, $tMeta['title']);
    // we assume the forum_id of '虚假广告与诈骗分区' is 2

    $tpl->assign('tid', $tid);
    $tpl->display('tpl:editsuccess');

    /*
    echo "now the following post has moved into '虚假广告与诈骗分区': ";
    echo $tMeta['title'];
    */

    die();
} catch (Exception $err) {
    echo $err;
    die();
}
