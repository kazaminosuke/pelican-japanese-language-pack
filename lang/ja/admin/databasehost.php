<?php

return [
    'nav_title' => 'データベースホスト',
    'model_label' => 'データベースホスト',
    'model_label_plural' => 'データベースホスト',
    'table' => [
        'database' => 'データベース',
        'name' => '名前',
        'host' => 'ホスト',
        'port' => 'ポート',
        'name_helper' => '空白の場合は自動でランダムな名前が生成されます',
        'username' => 'ユーザー名',
        'password' => 'パスワード',
        'remote' => '接続元',
        'remote_helper' => '接続を許可する場所です。空白の場合はどこからでも接続可能になります。',
        'max_connections' => '最大接続数',
        'created_at' => '作成日時',
        'connection_string' => 'JDBC 接続文字列',
    ],
    'error' => 'ホストへの接続エラー',
    'host' => 'ホスト',
    'host_help' => 'パネルから新しいデータベースを作成する際に、MySQLホストへ接続するために使用するIPアドレスまたはドメイン名。',
    'port' => 'ポート',
    'port_help' => 'ホストでMySQLが動作しているポート',
    'max_database' => '最大データベース数',
    'max_databases_help' => 'ホストで作成可能なデータベースの最大数です。上限に達した場合、新しいデータベースは作成できません。空白の場合は無制限となります。',
    'display_name' => '表示名',
    'display_name_help' => 'エンドユーザーに表示されるIPアドレスまたはドメイン名。',
    'username' => 'ユーザー名',
    'username_help' => 'システム上で新しいユーザーやデータベースを作成するための必要な権限を持つアカウントのユーザー名',
    'password' => 'パスワード',
    'password_help' => 'データベースユーザーのパスワード',
    'linked_nodes' => 'リンクされたノード',
    'linked_nodes_help' => 'この設定は、選択したノードでサーバーにデータベースを追加する際に、このデータベースホストをデフォルトとして使用する場合にのみ適用されます',
    'connection_error' => 'データベースホストへの接続エラー',
    'no_database_hosts' => 'データベースホストが存在しません',
    'no_databases' => 'データベースがありません',
    'no_nodes' => 'ノードが存在しません',
    'other_nodes' => 'ほかに :count 台のノード|ほかに :count 台のノード',
    'also_linked_to' => 'ほかに :count 台のノードと関連付けられています|ほかに :count 台のノードと関連付けられています',
    'nodes' => 'ノード',
    'delete_help' => 'このデータベースホストには既にデータベースが存在します',
    'unlimited' => '無制限',
    'anywhere' => 'どこからでも',

    'rotate' => '変更',
    'rotate_password' => 'パスワードを更新',
    'rotated' => 'パスワードが更新されました',
    'rotate_error' => 'パスワードの更新に失敗しました',
    'databases' => 'データベース',

    'setup' => [
        'preparations' => '準備',
        'database_setup' => 'データベース設定',
        'panel_setup' => 'パネル設定',

        'note' => 'データベースでサポートされているのはMySQL/ MariaDBです',
        'different_server' => 'パネルとデータベースは<i>別々の</i>サーバー上にありますか？',

        'database_user' => 'データベースユーザー',
        'cli_login' => 'Cliで<code>mysql -u root -p</code>を使用してmysqlにアクセスしてください',
        'command_create_user' => 'ユーザー作成コマンド',
        'command_assign_permissions' => '権限割当コマンド',
        'cli_exit' => '<code>exit</code>を使用してmysqlを終了してください',
        'external_access' => '外部のアクセス',
        'allow_external_access' => '
                                    <p>Chances are you\'ll need to allow external access to this MySQL instance in order to allow servers to connect to it.</p>
                                    <br>
                                    <p>To do this, open <code>my.cnf</code>, which varies in location depending on your OS and how MySQL was installed. You can type find <code>/etc -iname my.cnf</code> to locate it.</p>
                                    <br>
                                    <p>Open <code>my.cnf</code>, add text below to the bottom of the file and save it:<br>
                                    <code>[mysqld]<br>bind-address=0.0.0.0</code></p>
                                    <br>
                                    <p>Restart MySQL/ MariaDB to apply these changes. This will override the default MySQL configuration, which by default will only accept requests from localhost. Updating this will allow connections on all interfaces, and thus, external connections. Make sure to allow the MySQL port (default 3306) in your firewall.</p>
                                ',
    ],
];
