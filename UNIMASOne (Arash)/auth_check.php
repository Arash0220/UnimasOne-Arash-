function require_organizer(PDO $pdo, ?int $organization_id = null): array {
    require_login();

    // System admins automatically pass
    if (isset($_SESSION['user_account_role']) && $_SESSION['user_account_role'] === 'admin') {
        return ['role' => 'admin'];
    }

    if ($organization_id !== null) {
        $stmt = $pdo->prepare("
            SELECT om.organization_member_id, om.organization_member_organization_id, om.organization_member_role
            FROM Organization_Members om
            INNER JOIN Organizations o ON om.organization_member_organization_id = o.organization_id
            WHERE om.organization_member_user_id = :user_id
              AND om.organization_member_organization_id = :org_id
              AND om.organization_member_membership_status = 'active'
              AND o.organization_status = 'active'
            LIMIT 1
        ");
        $stmt->execute([
            ':user_id' => $_SESSION['user_id'],
            ':org_id'  => $organization_id
        ]);
    } else {
        $stmt = $pdo->prepare("
            SELECT om.organization_member_id, om.organization_member_organization_id, om.organization_member_role
            FROM Organization_Members om
            INNER JOIN Organizations o ON om.organization_member_organization_id = o.organization_id
            WHERE om.organization_member_user_id = :user_id
              AND om.organization_member_membership_status = 'active'
              AND o.organization_status = 'active'
            LIMIT 1
        ");
        $stmt->execute([':user_id' => $_SESSION['user_id']]);
    }

    $membership = $stmt->fetch();

    if (!$membership) {
        header("Location: index.php?error=forbidden");
        exit();
    }

    return $membership;
}