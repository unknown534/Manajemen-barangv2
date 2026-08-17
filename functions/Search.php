<?php

trait Search {

    // --- FUNGSI SEARCH ---
    public function searchAll($keyword, $page = 1, $limit = 3) {
        $conn = $this->db->getConnection();
        $offset = ($page - 1) * $limit;
        $search_term = "%$keyword%";

        $sql_cat_ids = "SELECT DISTINCT k.id 
                        FROM kategori k 
                        LEFT JOIN tbperabot p ON k.id = p.id_kategori 
                        WHERE k.nama LIKE ? OR p.namabarang LIKE ? 
                        ORDER BY k.nama ASC 
                        LIMIT ?, ?";
        
        $stmt_ids = $conn->prepare($sql_cat_ids);
        $stmt_ids->bind_param("ssii", $search_term, $search_term, $offset, $limit);
        $stmt_ids->execute();
        $result_ids = $stmt_ids->get_result();
        
        $cat_ids = [];
        while ($row = $result_ids->fetch_assoc()) {
            $cat_ids[] = $row['id'];
        }

        $sql_count = "SELECT COUNT(DISTINCT k.id) as total 
                      FROM kategori k 
                      LEFT JOIN tbperabot p ON k.id = p.id_kategori 
                      WHERE k.nama LIKE ? OR p.namabarang LIKE ?";
        $stmt_count = $conn->prepare($sql_count);
        $stmt_count->bind_param("ss", $search_term, $search_term);
        $stmt_count->execute();
        $total_categories = $stmt_count->get_result()->fetch_assoc()['total'];
        $total_pages = ceil($total_categories / $limit);

        $items = [];
        $empty_categories = [];

        if (!empty($cat_ids)) {
            $placeholders = implode(',', array_fill(0, count($cat_ids), '?'));
            $types = str_repeat('i', count($cat_ids));
            $types .= "ss";

            $sql_items = "SELECT p.*, k.nama as nama_kategori, k.id as cat_id_check
                          FROM tbperabot p 
                          JOIN kategori k ON p.id_kategori = k.id 
                          WHERE k.id IN ($placeholders) 
                          AND (p.namabarang LIKE ? OR k.nama LIKE ?)
                          ORDER BY k.nama, p.namabarang";
            
            $stmt_items = $conn->prepare($sql_items);
            $params = array_merge($cat_ids, [$search_term, $search_term]);
            $stmt_items->bind_param($types, ...$params);
            $stmt_items->execute();
            $result_items = $stmt_items->get_result();
            
            while ($row = $result_items->fetch_assoc()) {
                $items[] = $row;
            }

            $types_cat = str_repeat('i', count($cat_ids));
            $sql_cat_details = "SELECT * FROM kategori WHERE id IN ($placeholders) ORDER BY nama";
            $stmt_cat = $conn->prepare($sql_cat_details);
            $stmt_cat->bind_param($types_cat, ...$cat_ids);
            $stmt_cat->execute();
            $res_cat = $stmt_cat->get_result();

            while($cat = $res_cat->fetch_assoc()) {
                $found = false;
                foreach($items as $item) {
                    if($item['id_kategori'] == $cat['id']) {
                        $found = true;
                        break;
                    }
                }
                if(!$found) {
                    $empty_categories[] = $cat;
                }
            }
        }
        
        return [
            'items' => $items,
            'empty_categories' => $empty_categories,
            'total_pages' => $total_pages,
            'current_page' => (int)$page,
            'total_items' => $total_categories
        ];
    }
}
