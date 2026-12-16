-- Bo sung THEM THE LOAI va SACH cho Thu vien so (khong xoa du lieu hien co).
-- phpMyAdmin: chon CSDL thu_vien_so -> tab Import -> chon file nay. Co the chay lai nhieu lan, sach da co (cung ten + tac gia) se duoc bo qua.
USE thu_vien_so;
SET NAMES utf8mb4;

INSERT IGNORE INTO categories (name) VALUES
('Văn học Việt Nam'),
('Văn học nước ngoài'),
('Thiếu nhi'),
('Trinh thám – Kinh dị'),
('Khoa học viễn tưởng – Fantasy'),
('Lịch sử'),
('Kinh tế – Kinh doanh'),
('Kỹ năng sống'),
('Tâm lý học'),
('Triết học'),
('Chính trị – Xã hội'),
('Khoa học'),
('Công nghệ thông tin'),
('Toán học'),
('Y học – Sức khỏe'),
('Nghệ thuật – Kiến trúc'),
('Thơ'),
('Tôn giáo – Tâm linh'),
('Du lịch – Địa lý'),
('Nấu ăn – Ẩm thực'),
('Thể thao – Sức khỏe'),
('Truyện tranh – Manga'),
('Ngoại ngữ'),
('Giáo trình – Tham khảo'),
('Pháp luật'),
('Tiểu sử – Hồi ký');


-- Văn học Việt Nam
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Truyện Kiều', 'Nguyễn Du', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Truyện Kiều' AND b.author = 'Nguyễn Du');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tắt đèn', 'Ngô Tất Tố', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tắt đèn' AND b.author = 'Ngô Tất Tố');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Số đỏ', 'Vũ Trọng Phụng', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Số đỏ' AND b.author = 'Vũ Trọng Phụng');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giông tố', 'Vũ Trọng Phụng', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giông tố' AND b.author = 'Vũ Trọng Phụng');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Chí Phèo', 'Nam Cao', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Chí Phèo' AND b.author = 'Nam Cao');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Lão Hạc', 'Nam Cao', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Lão Hạc' AND b.author = 'Nam Cao');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Vợ nhặt', 'Kim Lân', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Vợ nhặt' AND b.author = 'Kim Lân');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nỗi buồn chiến tranh', 'Bảo Ninh', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nỗi buồn chiến tranh' AND b.author = 'Bảo Ninh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Mắt biếc', 'Nguyễn Nhật Ánh', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Mắt biếc' AND b.author = 'Nguyễn Nhật Ánh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cho tôi xin một vé đi tuổi thơ', 'Nguyễn Nhật Ánh', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cho tôi xin một vé đi tuổi thơ' AND b.author = 'Nguyễn Nhật Ánh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tôi thấy hoa vàng trên cỏ xanh', 'Nguyễn Nhật Ánh', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tôi thấy hoa vàng trên cỏ xanh' AND b.author = 'Nguyễn Nhật Ánh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cánh đồng bất tận', 'Nguyễn Ngọc Tư', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cánh đồng bất tận' AND b.author = 'Nguyễn Ngọc Tư');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Vang bóng một thời', 'Nguyễn Tuân', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Vang bóng một thời' AND b.author = 'Nguyễn Tuân');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Người lái đò sông Đà', 'Nguyễn Tuân', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Người lái đò sông Đà' AND b.author = 'Nguyễn Tuân');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Những ngày thơ ấu', 'Nguyên Hồng', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Những ngày thơ ấu' AND b.author = 'Nguyên Hồng');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đất rừng phương Nam', 'Đoàn Giỏi', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đất rừng phương Nam' AND b.author = 'Đoàn Giỏi');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bước đường cùng', 'Nguyễn Công Hoan', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bước đường cùng' AND b.author = 'Nguyễn Công Hoan');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tuổi thơ dữ dội', 'Phùng Quán', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tuổi thơ dữ dội' AND b.author = 'Phùng Quán');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thương nhớ mười hai', 'Vũ Bằng', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thương nhớ mười hai' AND b.author = 'Vũ Bằng');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Những thiên đường mù', 'Dương Thu Hương', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Những thiên đường mù' AND b.author = 'Dương Thu Hương');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Dế Mèn phiêu lưu ký (bản đặc biệt)', 'Tô Hoài', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Dế Mèn phiêu lưu ký (bản đặc biệt)' AND b.author = 'Tô Hoài');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hà Nội băm sáu phố phường', 'Thạch Lam', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hà Nội băm sáu phố phường' AND b.author = 'Thạch Lam');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Gió lạnh đầu mùa', 'Thạch Lam', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Gió lạnh đầu mùa' AND b.author = 'Thạch Lam');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Chiếc thuyền ngoài xa', 'Nguyễn Minh Châu', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Chiếc thuyền ngoài xa' AND b.author = 'Nguyễn Minh Châu');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Mảnh đất lắm người nhiều ma', 'Nguyễn Khắc Trường', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học Việt Nam'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Mảnh đất lắm người nhiều ma' AND b.author = 'Nguyễn Khắc Trường');

-- Văn học nước ngoài
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Những người khốn khổ', 'Victor Hugo', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Những người khốn khổ' AND b.author = 'Victor Hugo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Ông già và biển cả', 'Ernest Hemingway', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Ông già và biển cả' AND b.author = 'Ernest Hemingway');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tội ác và hình phạt', 'Fyodor Dostoevsky', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tội ác và hình phạt' AND b.author = 'Fyodor Dostoevsky');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Anh em nhà Karamazov', 'Fyodor Dostoevsky', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Anh em nhà Karamazov' AND b.author = 'Fyodor Dostoevsky');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Chiến tranh và hòa bình', 'Lev Tolstoy', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Chiến tranh và hòa bình' AND b.author = 'Lev Tolstoy');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Anna Karenina', 'Lev Tolstoy', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Anna Karenina' AND b.author = 'Lev Tolstoy');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Kiêu hãnh và định kiến', 'Jane Austen', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Kiêu hãnh và định kiến' AND b.author = 'Jane Austen');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đồi gió hú', 'Emily Brontë', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đồi gió hú' AND b.author = 'Emily Brontë');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Jane Eyre', 'Charlotte Brontë', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Jane Eyre' AND b.author = 'Charlotte Brontë');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giết con chim nhại', 'Harper Lee', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giết con chim nhại' AND b.author = 'Harper Lee');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đại gia Gatsby', 'F. Scott Fitzgerald', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đại gia Gatsby' AND b.author = 'F. Scott Fitzgerald');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT '1984', 'George Orwell', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = '1984' AND b.author = 'George Orwell');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Trại súc vật', 'George Orwell', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Trại súc vật' AND b.author = 'George Orwell');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Rừng Na Uy', 'Haruki Murakami', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Rừng Na Uy' AND b.author = 'Haruki Murakami');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Kafka bên bờ biển', 'Haruki Murakami', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Kafka bên bờ biển' AND b.author = 'Haruki Murakami');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Trăm năm cô đơn', 'Gabriel García Márquez', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Trăm năm cô đơn' AND b.author = 'Gabriel García Márquez');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bà Bovary', 'Gustave Flaubert', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bà Bovary' AND b.author = 'Gustave Flaubert');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đỏ và đen', 'Stendhal', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đỏ và đen' AND b.author = 'Stendhal');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Người xa lạ', 'Albert Camus', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Người xa lạ' AND b.author = 'Albert Camus');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Kẻ trộm sách', 'Markus Zusak', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Kẻ trộm sách' AND b.author = 'Markus Zusak');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cuốn theo chiều gió', 'Margaret Mitchell', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cuốn theo chiều gió' AND b.author = 'Margaret Mitchell');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bố già', 'Mario Puzo', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bố già' AND b.author = 'Mario Puzo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Chuông nguyện hồn ai', 'Ernest Hemingway', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Chuông nguyện hồn ai' AND b.author = 'Ernest Hemingway');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thép đã tôi thế đấy', 'Nikolai Ostrovsky', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thép đã tôi thế đấy' AND b.author = 'Nikolai Ostrovsky');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sông Đông êm đềm', 'Mikhail Sholokhov', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sông Đông êm đềm' AND b.author = 'Mikhail Sholokhov');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cuộc đời của Pi', 'Yann Martel', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cuộc đời của Pi' AND b.author = 'Yann Martel');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tôi là con mèo', 'Natsume Sōseki', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tôi là con mèo' AND b.author = 'Natsume Sōseki');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sống', 'Dư Hoa', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sống' AND b.author = 'Dư Hoa');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hồng lâu mộng', 'Tào Tuyết Cần', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hồng lâu mộng' AND b.author = 'Tào Tuyết Cần');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tam quốc diễn nghĩa', 'La Quán Trung', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tam quốc diễn nghĩa' AND b.author = 'La Quán Trung');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tây du ký', 'Ngô Thừa Ân', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tây du ký' AND b.author = 'Ngô Thừa Ân');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thủy hử', 'Thi Nại Am', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Văn học nước ngoài'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thủy hử' AND b.author = 'Thi Nại Am');

-- Thiếu nhi
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hoàng tử bé', 'Antoine de Saint-Exupéry', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hoàng tử bé' AND b.author = 'Antoine de Saint-Exupéry');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Alice ở xứ sở thần tiên', 'Lewis Carroll', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Alice ở xứ sở thần tiên' AND b.author = 'Lewis Carroll');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Pippi Tất Dài', 'Astrid Lindgren', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Pippi Tất Dài' AND b.author = 'Astrid Lindgren');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Totto-chan bên cửa sổ', 'Kuroyanagi Tetsuko', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Totto-chan bên cửa sổ' AND b.author = 'Kuroyanagi Tetsuko');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Charlie và nhà máy sôcôla', 'Roald Dahl', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Charlie và nhà máy sôcôla' AND b.author = 'Roald Dahl');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Matilda', 'Roald Dahl', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Matilda' AND b.author = 'Roald Dahl');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Peter Pan', 'J. M. Barrie', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Peter Pan' AND b.author = 'J. M. Barrie');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Phù thủy xứ Oz', 'L. Frank Baum', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Phù thủy xứ Oz' AND b.author = 'L. Frank Baum');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cuộc phiêu lưu của Tom Sawyer', 'Mark Twain', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cuộc phiêu lưu của Tom Sawyer' AND b.author = 'Mark Twain');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Chuyện con mèo dạy hải âu bay', 'Luis Sepúlveda', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Chuyện con mèo dạy hải âu bay' AND b.author = 'Luis Sepúlveda');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Kính vạn hoa', 'Nguyễn Nhật Ánh', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Kính vạn hoa' AND b.author = 'Nguyễn Nhật Ánh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nhóc Nicolas', 'René Goscinny, Jean-Jacques Sempé', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nhóc Nicolas' AND b.author = 'René Goscinny, Jean-Jacques Sempé');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cuộc phiêu lưu của Huckleberry Finn', 'Mark Twain', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cuộc phiêu lưu của Huckleberry Finn' AND b.author = 'Mark Twain');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cô bé quàng khăn đỏ và các truyện cổ Grimm', 'Anh em nhà Grimm', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cô bé quàng khăn đỏ và các truyện cổ Grimm' AND b.author = 'Anh em nhà Grimm');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Truyện cổ Andersen', 'Hans Christian Andersen', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Truyện cổ Andersen' AND b.author = 'Hans Christian Andersen');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Heidi', 'Johanna Spyri', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Heidi' AND b.author = 'Johanna Spyri');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Mary Poppins', 'P. L. Travers', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Mary Poppins' AND b.author = 'P. L. Travers');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cuốn sách rừng xanh', 'Rudyard Kipling', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cuốn sách rừng xanh' AND b.author = 'Rudyard Kipling');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Khu vườn bí mật', 'Frances Hodgson Burnett', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Thiếu nhi'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Khu vườn bí mật' AND b.author = 'Frances Hodgson Burnett');

-- Trinh thám – Kinh dị
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sherlock Holmes toàn tập', 'Arthur Conan Doyle', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sherlock Holmes toàn tập' AND b.author = 'Arthur Conan Doyle');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Án mạng trên chuyến tàu tốc hành Phương Đông', 'Agatha Christie', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Án mạng trên chuyến tàu tốc hành Phương Đông' AND b.author = 'Agatha Christie');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Và rồi chẳng còn ai', 'Agatha Christie', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Và rồi chẳng còn ai' AND b.author = 'Agatha Christie');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cái chết trên sông Nile', 'Agatha Christie', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cái chết trên sông Nile' AND b.author = 'Agatha Christie');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Mật mã Da Vinci', 'Dan Brown', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Mật mã Da Vinci' AND b.author = 'Dan Brown');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thiên thần và ác quỷ', 'Dan Brown', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thiên thần và ác quỷ' AND b.author = 'Dan Brown');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nghi phạm X', 'Higashino Keigo', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nghi phạm X' AND b.author = 'Higashino Keigo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cô gái mất tích', 'Gillian Flynn', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cô gái mất tích' AND b.author = 'Gillian Flynn');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cô gái có hình xăm rồng', 'Stieg Larsson', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cô gái có hình xăm rồng' AND b.author = 'Stieg Larsson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cõi u mê (The Shining)', 'Stephen King', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cõi u mê (The Shining)' AND b.author = 'Stephen King');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'It – Gã hề ma quái', 'Stephen King', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'It – Gã hề ma quái' AND b.author = 'Stephen King');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Dracula', 'Bram Stoker', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Dracula' AND b.author = 'Bram Stoker');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Frankenstein', 'Mary Shelley', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Frankenstein' AND b.author = 'Mary Shelley');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sự im lặng của bầy cừu', 'Thomas Harris', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sự im lặng của bầy cừu' AND b.author = 'Thomas Harris');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Arsène Lupin, siêu đạo chích', 'Maurice Leblanc', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Arsène Lupin, siêu đạo chích' AND b.author = 'Maurice Leblanc');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cô gái trên tàu', 'Paula Hawkins', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cô gái trên tàu' AND b.author = 'Paula Hawkins');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bệnh nhân thầm lặng', 'Alex Michaelides', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Trinh thám – Kinh dị'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bệnh nhân thầm lặng' AND b.author = 'Alex Michaelides');

-- Khoa học viễn tưởng – Fantasy
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Harry Potter và Hòn đá Phù thủy', 'J. K. Rowling', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Harry Potter và Hòn đá Phù thủy' AND b.author = 'J. K. Rowling');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Harry Potter và Phòng chứa Bí mật', 'J. K. Rowling', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Harry Potter và Phòng chứa Bí mật' AND b.author = 'J. K. Rowling');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Chúa tể những chiếc nhẫn', 'J. R. R. Tolkien', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Chúa tể những chiếc nhẫn' AND b.author = 'J. R. R. Tolkien');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hobbit', 'J. R. R. Tolkien', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hobbit' AND b.author = 'J. R. R. Tolkien');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Dune – Xứ cát', 'Frank Herbert', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Dune – Xứ cát' AND b.author = 'Frank Herbert');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hai vạn dặm dưới đáy biển', 'Jules Verne', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hai vạn dặm dưới đáy biển' AND b.author = 'Jules Verne');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Du hành vào lòng đất', 'Jules Verne', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Du hành vào lòng đất' AND b.author = 'Jules Verne');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cỗ máy thời gian', 'H. G. Wells', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cỗ máy thời gian' AND b.author = 'H. G. Wells');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cuộc chiến giữa các thế giới', 'H. G. Wells', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cuộc chiến giữa các thế giới' AND b.author = 'H. G. Wells');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tôi, người máy', 'Isaac Asimov', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tôi, người máy' AND b.author = 'Isaac Asimov');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nền móng (Foundation)', 'Isaac Asimov', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nền móng (Foundation)' AND b.author = 'Isaac Asimov');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Trò chơi vương quyền', 'George R. R. Martin', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Trò chơi vương quyền' AND b.author = 'George R. R. Martin');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Trò chơi của Ender', 'Orson Scott Card', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Trò chơi của Ender' AND b.author = 'Orson Scott Card');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tam thể', 'Lưu Từ Hân', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tam thể' AND b.author = 'Lưu Từ Hân');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Biên niên sử Narnia', 'C. S. Lewis', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Biên niên sử Narnia' AND b.author = 'C. S. Lewis');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hướng dẫn quá giang thiên hà', 'Douglas Adams', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hướng dẫn quá giang thiên hà' AND b.author = 'Douglas Adams');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Neuromancer', 'William Gibson', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Neuromancer' AND b.author = 'William Gibson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Fahrenheit 451', 'Ray Bradbury', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Fahrenheit 451' AND b.author = 'Ray Bradbury');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thế giới mới tươi đẹp', 'Aldous Huxley', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thế giới mới tươi đẹp' AND b.author = 'Aldous Huxley');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bàn tay trái của bóng tối', 'Ursula K. Le Guin', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học viễn tưởng – Fantasy'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bàn tay trái của bóng tối' AND b.author = 'Ursula K. Le Guin');

-- Lịch sử
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Việt Nam sử lược', 'Trần Trọng Kim', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Việt Nam sử lược' AND b.author = 'Trần Trọng Kim');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đại Việt sử ký toàn thư', 'Ngô Sĩ Liên', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đại Việt sử ký toàn thư' AND b.author = 'Ngô Sĩ Liên');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Súng, vi trùng và thép', 'Jared Diamond', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Súng, vi trùng và thép' AND b.author = 'Jared Diamond');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sử ký', 'Tư Mã Thiên', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sử ký' AND b.author = 'Tư Mã Thiên');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Lịch sử văn minh thế giới', 'Will Durant', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Lịch sử văn minh thế giới' AND b.author = 'Will Durant');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Homo Deus: Lược sử tương lai', 'Yuval Noah Harari', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Homo Deus: Lược sử tương lai' AND b.author = 'Yuval Noah Harari');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT '21 bài học cho thế kỷ 21', 'Yuval Noah Harari', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = '21 bài học cho thế kỷ 21' AND b.author = 'Yuval Noah Harari');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Binh pháp Tôn Tử', 'Tôn Tử', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Binh pháp Tôn Tử' AND b.author = 'Tôn Tử');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Một cơn gió bụi', 'Trần Trọng Kim', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Một cơn gió bụi' AND b.author = 'Trần Trọng Kim');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đại Nam thực lục', 'Quốc sử quán triều Nguyễn', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đại Nam thực lục' AND b.author = 'Quốc sử quán triều Nguyễn');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Việt Nam văn hóa sử cương', 'Đào Duy Anh', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Việt Nam văn hóa sử cương' AND b.author = 'Đào Duy Anh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đại cương lịch sử Việt Nam', 'Trương Hữu Quýnh, Đinh Xuân Lâm, Lê Mậu Hãn', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đại cương lịch sử Việt Nam' AND b.author = 'Trương Hữu Quýnh, Đinh Xuân Lâm, Lê Mậu Hãn');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Chiến tranh thế giới thứ hai', 'Antony Beevor', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Chiến tranh thế giới thứ hai' AND b.author = 'Antony Beevor');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đế chế La Mã: SPQR', 'Mary Beard', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đế chế La Mã: SPQR' AND b.author = 'Mary Beard');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Điện Biên Phủ – Điểm hẹn lịch sử', 'Võ Nguyên Giáp', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Điện Biên Phủ – Điểm hẹn lịch sử' AND b.author = 'Võ Nguyên Giáp');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tiến trình lịch sử Việt Nam', 'Nguyễn Quang Ngọc', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Lịch sử'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tiến trình lịch sử Việt Nam' AND b.author = 'Nguyễn Quang Ngọc');

-- Kinh tế – Kinh doanh
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cha giàu cha nghèo', 'Robert T. Kiyosaki', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cha giàu cha nghèo' AND b.author = 'Robert T. Kiyosaki');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nghĩ giàu làm giàu', 'Napoleon Hill', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nghĩ giàu làm giàu' AND b.author = 'Napoleon Hill');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Từ tốt đến vĩ đại', 'Jim Collins', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Từ tốt đến vĩ đại' AND b.author = 'Jim Collins');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Khởi nghiệp tinh gọn', 'Eric Ries', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Khởi nghiệp tinh gọn' AND b.author = 'Eric Ries');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Từ 0 đến 1', 'Peter Thiel', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Từ 0 đến 1' AND b.author = 'Peter Thiel');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nhà đầu tư thông minh', 'Benjamin Graham', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nhà đầu tư thông minh' AND b.author = 'Benjamin Graham');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Của cải của các quốc gia', 'Adam Smith', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Của cải của các quốc gia' AND b.author = 'Adam Smith');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tư bản', 'Karl Marx', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tư bản' AND b.author = 'Karl Marx');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Marketing căn bản', 'Philip Kotler', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Marketing căn bản' AND b.author = 'Philip Kotler');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Chiến lược đại dương xanh', 'W. Chan Kim, Renée Mauborgne', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Chiến lược đại dương xanh' AND b.author = 'W. Chan Kim, Renée Mauborgne');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Kinh tế học hài hước', 'Steven D. Levitt, Stephen J. Dubner', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Kinh tế học hài hước' AND b.author = 'Steven D. Levitt, Stephen J. Dubner');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cú hích', 'Richard H. Thaler, Cass R. Sunstein', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cú hích' AND b.author = 'Richard H. Thaler, Cass R. Sunstein');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Quản trị học', 'Stephen P. Robbins', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Quản trị học' AND b.author = 'Stephen P. Robbins');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Kinh tế học', 'Paul A. Samuelson', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Kinh tế học' AND b.author = 'Paul A. Samuelson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bí mật tư duy triệu phú', 'T. Harv Eker', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bí mật tư duy triệu phú' AND b.author = 'T. Harv Eker');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tâm lý học về tiền', 'Morgan Housel', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tâm lý học về tiền' AND b.author = 'Morgan Housel');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bán hàng đỉnh cao', 'Brian Tracy', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bán hàng đỉnh cao' AND b.author = 'Brian Tracy');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Quốc gia khởi nghiệp', 'Dan Senor, Saul Singer', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Quốc gia khởi nghiệp' AND b.author = 'Dan Senor, Saul Singer');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Dám nghĩ lớn', 'David J. Schwartz', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Kinh tế – Kinh doanh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Dám nghĩ lớn' AND b.author = 'David J. Schwartz');

-- Kỹ năng sống
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT '7 thói quen của người thành đạt', 'Stephen R. Covey', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = '7 thói quen của người thành đạt' AND b.author = 'Stephen R. Covey');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Quẳng gánh lo đi và vui sống', 'Dale Carnegie', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Quẳng gánh lo đi và vui sống' AND b.author = 'Dale Carnegie');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sức mạnh của thói quen', 'Charles Duhigg', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sức mạnh của thói quen' AND b.author = 'Charles Duhigg');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thói quen nguyên tử', 'James Clear', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thói quen nguyên tử' AND b.author = 'James Clear');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nghệ thuật tinh tế của việc đếch quan tâm', 'Mark Manson', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nghệ thuật tinh tế của việc đếch quan tâm' AND b.author = 'Mark Manson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đời thay đổi khi chúng ta thay đổi', 'Andrew Matthews', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đời thay đổi khi chúng ta thay đổi' AND b.author = 'Andrew Matthews');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cà phê cùng Tony', 'Tony Buổi Sáng', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cà phê cùng Tony' AND b.author = 'Tony Buổi Sáng');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Trên đường băng', 'Tony Buổi Sáng', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Trên đường băng' AND b.author = 'Tony Buổi Sáng');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nhà lãnh đạo không chức danh', 'Robin Sharma', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nhà lãnh đạo không chức danh' AND b.author = 'Robin Sharma');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hiểu về trái tim', 'Minh Niệm', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hiểu về trái tim' AND b.author = 'Minh Niệm');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Dám bị ghét', 'Kishimi Ichiro, Koga Fumitake', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Dám bị ghét' AND b.author = 'Kishimi Ichiro, Koga Fumitake');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Deep Work – Làm việc sâu', 'Cal Newport', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Deep Work – Làm việc sâu' AND b.author = 'Cal Newport');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đàn ông sao Hỏa, đàn bà sao Kim', 'John Gray', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đàn ông sao Hỏa, đàn bà sao Kim' AND b.author = 'John Gray');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tôi tự học', 'Nguyễn Duy Cần', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tôi tự học' AND b.author = 'Nguyễn Duy Cần');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Muôn kiếp nhân sinh', 'Nguyên Phong', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Muôn kiếp nhân sinh' AND b.author = 'Nguyên Phong');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Khéo ăn nói sẽ có được thiên hạ', 'Trác Nhã', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Khéo ăn nói sẽ có được thiên hạ' AND b.author = 'Trác Nhã');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Phép màu của sự ngăn nắp', 'Marie Kondo', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Phép màu của sự ngăn nắp' AND b.author = 'Marie Kondo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tư duy phản biện', 'Richard Paul, Linda Elder', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tư duy phản biện' AND b.author = 'Richard Paul, Linda Elder');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Mindset – Tâm lý học thành công', 'Carol S. Dweck', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Kỹ năng sống'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Mindset – Tâm lý học thành công' AND b.author = 'Carol S. Dweck');

-- Tâm lý học
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tư duy nhanh và chậm', 'Daniel Kahneman', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tư duy nhanh và chậm' AND b.author = 'Daniel Kahneman');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tâm lý học đám đông', 'Gustave Le Bon', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tâm lý học đám đông' AND b.author = 'Gustave Le Bon');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Phân tâm học nhập môn', 'Sigmund Freud', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Phân tâm học nhập môn' AND b.author = 'Sigmund Freud');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đi tìm lẽ sống', 'Viktor E. Frankl', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đi tìm lẽ sống' AND b.author = 'Viktor E. Frankl');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Dòng chảy (Flow)', 'Mihaly Csikszentmihalyi', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Dòng chảy (Flow)' AND b.author = 'Mihaly Csikszentmihalyi');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Trí tuệ cảm xúc', 'Daniel Goleman', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Trí tuệ cảm xúc' AND b.author = 'Daniel Goleman');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sức mạnh của hiện tại', 'Eckhart Tolle', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sức mạnh của hiện tại' AND b.author = 'Eckhart Tolle');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Ảnh hưởng: Tâm lý học về thuyết phục', 'Robert B. Cialdini', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Ảnh hưởng: Tâm lý học về thuyết phục' AND b.author = 'Robert B. Cialdini');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Phi lý trí', 'Dan Ariely', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Phi lý trí' AND b.author = 'Dan Ariely');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tâm lý học phát triển', 'Laura E. Berk', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tâm lý học phát triển' AND b.author = 'Laura E. Berk');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nhập môn tâm lý học', 'Philip Zimbardo', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nhập môn tâm lý học' AND b.author = 'Philip Zimbardo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tâm lý học xã hội', 'David G. Myers', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Tâm lý học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tâm lý học xã hội' AND b.author = 'David G. Myers');

-- Triết học
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thế giới của Sophie', 'Jostein Gaarder', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thế giới của Sophie' AND b.author = 'Jostein Gaarder');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bàn về khế ước xã hội', 'Jean-Jacques Rousseau', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bàn về khế ước xã hội' AND b.author = 'Jean-Jacques Rousseau');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Suy tưởng', 'Marcus Aurelius', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Suy tưởng' AND b.author = 'Marcus Aurelius');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cộng hòa', 'Plato', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cộng hòa' AND b.author = 'Plato');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đạo Đức Kinh', 'Lão Tử', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đạo Đức Kinh' AND b.author = 'Lão Tử');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Luận ngữ', 'Khổng Tử', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Luận ngữ' AND b.author = 'Khổng Tử');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Zarathustra đã nói như thế', 'Friedrich Nietzsche', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Zarathustra đã nói như thế' AND b.author = 'Friedrich Nietzsche');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tồn tại và hư vô', 'Jean-Paul Sartre', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tồn tại và hư vô' AND b.author = 'Jean-Paul Sartre');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Lược sử triết học', 'Nigel Warburton', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Lược sử triết học' AND b.author = 'Nigel Warburton');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bàn về tự do', 'John Stuart Mill', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bàn về tự do' AND b.author = 'John Stuart Mill');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Phê phán lý tính thuần túy', 'Immanuel Kant', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Phê phán lý tính thuần túy' AND b.author = 'Immanuel Kant');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bàn về sự ngắn ngủi của đời người', 'Seneca', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bàn về sự ngắn ngủi của đời người' AND b.author = 'Seneca');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Trang Tử – Nam Hoa Kinh', 'Trang Tử', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Trang Tử – Nam Hoa Kinh' AND b.author = 'Trang Tử');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đạo đức học Nicomachus', 'Aristotle', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đạo đức học Nicomachus' AND b.author = 'Aristotle');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Mạnh Tử', 'Mạnh Tử', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Triết học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Mạnh Tử' AND b.author = 'Mạnh Tử');

-- Chính trị – Xã hội
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Quân vương', 'Niccolò Machiavelli', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Quân vương' AND b.author = 'Niccolò Machiavelli');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tinh thần pháp luật', 'Montesquieu', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tinh thần pháp luật' AND b.author = 'Montesquieu');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nền dân trị Mỹ', 'Alexis de Tocqueville', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nền dân trị Mỹ' AND b.author = 'Alexis de Tocqueville');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thế giới phẳng', 'Thomas L. Friedman', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thế giới phẳng' AND b.author = 'Thomas L. Friedman');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Va chạm của các nền văn minh', 'Samuel P. Huntington', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Va chạm của các nền văn minh' AND b.author = 'Samuel P. Huntington');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tại sao các quốc gia thất bại', 'Daron Acemoglu, James A. Robinson', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tại sao các quốc gia thất bại' AND b.author = 'Daron Acemoglu, James A. Robinson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nguồn gốc của chủ nghĩa toàn trị', 'Hannah Arendt', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nguồn gốc của chủ nghĩa toàn trị' AND b.author = 'Hannah Arendt');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giới tính thứ hai', 'Simone de Beauvoir', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giới tính thứ hai' AND b.author = 'Simone de Beauvoir');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nhà nước và cách mạng', 'V. I. Lenin', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nhà nước và cách mạng' AND b.author = 'V. I. Lenin');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Leviathan', 'Thomas Hobbes', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Leviathan' AND b.author = 'Thomas Hobbes');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tuyên ngôn của Đảng Cộng sản', 'Karl Marx, Friedrich Engels', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tuyên ngôn của Đảng Cộng sản' AND b.author = 'Karl Marx, Friedrich Engels');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sự phát triển như là tự do', 'Amartya Sen', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Chính trị – Xã hội'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sự phát triển như là tự do' AND b.author = 'Amartya Sen');

-- Khoa học
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Vũ trụ trong vỏ hạt dẻ', 'Stephen Hawking', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Vũ trụ trong vỏ hạt dẻ' AND b.author = 'Stephen Hawking');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cosmos – Vũ trụ', 'Carl Sagan', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cosmos – Vũ trụ' AND b.author = 'Carl Sagan');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nguồn gốc các loài', 'Charles Darwin', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nguồn gốc các loài' AND b.author = 'Charles Darwin');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Gen vị kỷ', 'Richard Dawkins', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Gen vị kỷ' AND b.author = 'Richard Dawkins');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Vũ trụ thanh lịch', 'Brian Greene', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Vũ trụ thanh lịch' AND b.author = 'Brian Greene');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thiết kế vĩ đại', 'Stephen Hawking, Leonard Mlodinow', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thiết kế vĩ đại' AND b.author = 'Stephen Hawking, Leonard Mlodinow');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Lược sử vạn vật', 'Bill Bryson', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Lược sử vạn vật' AND b.author = 'Bill Bryson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bảy bài học ngắn về vật lý', 'Carlo Rovelli', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bảy bài học ngắn về vật lý' AND b.author = 'Carlo Rovelli');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Mùa xuân vắng lặng', 'Rachel Carson', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Mùa xuân vắng lặng' AND b.author = 'Rachel Carson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Vật lý thiên văn cho người vội vã', 'Neil deGrasse Tyson', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Vật lý thiên văn cho người vội vã' AND b.author = 'Neil deGrasse Tyson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Một chấm xanh mờ nhạt', 'Carl Sagan', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Một chấm xanh mờ nhạt' AND b.author = 'Carl Sagan');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cuộc sống bí mật của cây', 'Peter Wohlleben', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cuộc sống bí mật của cây' AND b.author = 'Peter Wohlleben');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Vật lý của những điều bất khả', 'Michio Kaku', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Vật lý của những điều bất khả' AND b.author = 'Michio Kaku');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Trật tự của thời gian', 'Carlo Rovelli', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Khoa học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Trật tự của thời gian' AND b.author = 'Carlo Rovelli');

-- Công nghệ thông tin
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Clean Architecture', 'Robert C. Martin', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Clean Architecture' AND b.author = 'Robert C. Martin');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Design Patterns: Elements of Reusable Object-Oriented Software', 'Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Design Patterns: Elements of Reusable Object-Oriented Software' AND b.author = 'Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'The Pragmatic Programmer', 'Andrew Hunt, David Thomas', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'The Pragmatic Programmer' AND b.author = 'Andrew Hunt, David Thomas');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Introduction to Algorithms', 'Thomas H. Cormen, Charles E. Leiserson, Ronald L. Rivest, Clifford Stein', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Introduction to Algorithms' AND b.author = 'Thomas H. Cormen, Charles E. Leiserson, Ronald L. Rivest, Clifford Stein');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Code Complete', 'Steve McConnell', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Code Complete' AND b.author = 'Steve McConnell');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Refactoring', 'Martin Fowler', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Refactoring' AND b.author = 'Martin Fowler');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Effective Java', 'Joshua Bloch', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Effective Java' AND b.author = 'Joshua Bloch');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Head First Java', 'Kathy Sierra, Bert Bates', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Head First Java' AND b.author = 'Kathy Sierra, Bert Bates');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Python Crash Course', 'Eric Matthes', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Python Crash Course' AND b.author = 'Eric Matthes');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Automate the Boring Stuff with Python', 'Al Sweigart', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Automate the Boring Stuff with Python' AND b.author = 'Al Sweigart');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Computer Networking: A Top-Down Approach', 'James F. Kurose, Keith W. Ross', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Computer Networking: A Top-Down Approach' AND b.author = 'James F. Kurose, Keith W. Ross');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Operating System Concepts', 'Abraham Silberschatz, Peter B. Galvin, Greg Gagne', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Operating System Concepts' AND b.author = 'Abraham Silberschatz, Peter B. Galvin, Greg Gagne');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Artificial Intelligence: A Modern Approach', 'Stuart Russell, Peter Norvig', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Artificial Intelligence: A Modern Approach' AND b.author = 'Stuart Russell, Peter Norvig');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Deep Learning', 'Ian Goodfellow, Yoshua Bengio, Aaron Courville', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Deep Learning' AND b.author = 'Ian Goodfellow, Yoshua Bengio, Aaron Courville');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hands-On Machine Learning', 'Aurélien Géron', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hands-On Machine Learning' AND b.author = 'Aurélien Géron');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'The Mythical Man-Month', 'Frederick P. Brooks Jr.', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'The Mythical Man-Month' AND b.author = 'Frederick P. Brooks Jr.');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Learning SQL', 'Alan Beaulieu', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Learning SQL' AND b.author = 'Alan Beaulieu');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'JavaScript: The Good Parts', 'Douglas Crockford', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'JavaScript: The Good Parts' AND b.author = 'Douglas Crockford');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Designing Data-Intensive Applications', 'Martin Kleppmann', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Designing Data-Intensive Applications' AND b.author = 'Martin Kleppmann');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'The C Programming Language', 'Brian W. Kernighan, Dennis M. Ritchie', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'The C Programming Language' AND b.author = 'Brian W. Kernighan, Dennis M. Ritchie');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Structure and Interpretation of Computer Programs', 'Harold Abelson, Gerald Jay Sussman', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Structure and Interpretation of Computer Programs' AND b.author = 'Harold Abelson, Gerald Jay Sussman');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cracking the Coding Interview', 'Gayle Laakmann McDowell', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cracking the Coding Interview' AND b.author = 'Gayle Laakmann McDowell');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Eloquent JavaScript', 'Marijn Haverbeke', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Eloquent JavaScript' AND b.author = 'Marijn Haverbeke');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Database System Concepts', 'Abraham Silberschatz, Henry F. Korth, S. Sudarshan', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Công nghệ thông tin'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Database System Concepts' AND b.author = 'Abraham Silberschatz, Henry F. Korth, S. Sudarshan');

-- Toán học
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giải một bài toán như thế nào', 'George Pólya', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giải một bài toán như thế nào' AND b.author = 'George Pólya');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Định lý cuối cùng của Fermat', 'Simon Singh', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Định lý cuối cùng của Fermat' AND b.author = 'Simon Singh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Mật mã: Lịch sử mã hóa và giải mã', 'Simon Singh', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Mật mã: Lịch sử mã hóa và giải mã' AND b.author = 'Simon Singh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Gödel, Escher, Bach', 'Douglas R. Hofstadter', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Gödel, Escher, Bach' AND b.author = 'Douglas R. Hofstadter');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Principles of Mathematical Analysis', 'Walter Rudin', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Principles of Mathematical Analysis' AND b.author = 'Walter Rudin');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Linear Algebra and Its Applications', 'Gilbert Strang', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Linear Algebra and Its Applications' AND b.author = 'Gilbert Strang');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Calculus', 'James Stewart', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Calculus' AND b.author = 'James Stewart');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cơ sở (Elements)', 'Euclid', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cơ sở (Elements)' AND b.author = 'Euclid');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Toán học và trí tưởng tượng', 'Edward Kasner, James Newman', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Toán học và trí tưởng tượng' AND b.author = 'Edward Kasner, James Newman');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nhập môn xác suất', 'Dimitri P. Bertsekas, John N. Tsitsiklis', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nhập môn xác suất' AND b.author = 'Dimitri P. Bertsekas, John N. Tsitsiklis');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Concrete Mathematics', 'Ronald L. Graham, Donald E. Knuth, Oren Patashnik', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Toán học'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Concrete Mathematics' AND b.author = 'Ronald L. Graham, Donald E. Knuth, Oren Patashnik');

-- Y học – Sức khỏe
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tại sao chúng ta ngủ', 'Matthew Walker', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tại sao chúng ta ngủ' AND b.author = 'Matthew Walker');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cơ thể con người', 'Bill Bryson', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cơ thể con người' AND b.author = 'Bill Bryson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hoàng đế của mọi loại bệnh tật', 'Siddhartha Mukherjee', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hoàng đế của mọi loại bệnh tật' AND b.author = 'Siddhartha Mukherjee');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Gen: Lịch sử thân mật', 'Siddhartha Mukherjee', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Gen: Lịch sử thân mật' AND b.author = 'Siddhartha Mukherjee');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Khi hơi thở hóa thinh không', 'Paul Kalanithi', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Khi hơi thở hóa thinh không' AND b.author = 'Paul Kalanithi');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'How Not to Die', 'Michael Greger', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'How Not to Die' AND b.author = 'Michael Greger');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hải Thượng y tông tâm lĩnh', 'Lê Hữu Trác', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hải Thượng y tông tâm lĩnh' AND b.author = 'Lê Hữu Trác');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Atlas giải phẫu người', 'Frank H. Netter', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Atlas giải phẫu người' AND b.author = 'Frank H. Netter');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sinh lý học y khoa', 'Arthur C. Guyton, John E. Hall', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sinh lý học y khoa' AND b.author = 'Arthur C. Guyton, John E. Hall');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hơi thở: Khoa học mới về một nghệ thuật đã mất', 'James Nestor', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hơi thở: Khoa học mới về một nghệ thuật đã mất' AND b.author = 'James Nestor');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cơ thể ghi nhớ mọi điều', 'Bessel van der Kolk', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Y học – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cơ thể ghi nhớ mọi điều' AND b.author = 'Bessel van der Kolk');

-- Nghệ thuật – Kiến trúc
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Câu chuyện nghệ thuật', 'E. H. Gombrich', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Nghệ thuật – Kiến trúc'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Câu chuyện nghệ thuật' AND b.author = 'E. H. Gombrich');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cách nhìn (Ways of Seeing)', 'John Berger', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Nghệ thuật – Kiến trúc'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cách nhìn (Ways of Seeing)' AND b.author = 'John Berger');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bàn về nhiếp ảnh', 'Susan Sontag', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Nghệ thuật – Kiến trúc'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bàn về nhiếp ảnh' AND b.author = 'Susan Sontag');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nghệ thuật điện ảnh', 'David Bordwell, Kristin Thompson', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Nghệ thuật – Kiến trúc'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nghệ thuật điện ảnh' AND b.author = 'David Bordwell, Kristin Thompson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hướng tới một nền kiến trúc', 'Le Corbusier', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Nghệ thuật – Kiến trúc'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hướng tới một nền kiến trúc' AND b.author = 'Le Corbusier');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Ngôn ngữ kiểu mẫu', 'Christopher Alexander', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Nghệ thuật – Kiến trúc'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Ngôn ngữ kiểu mẫu' AND b.author = 'Christopher Alexander');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nghệ thuật và ảo giác', 'E. H. Gombrich', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Nghệ thuật – Kiến trúc'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nghệ thuật và ảo giác' AND b.author = 'E. H. Gombrich');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Steal Like an Artist', 'Austin Kleon', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Nghệ thuật – Kiến trúc'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Steal Like an Artist' AND b.author = 'Austin Kleon');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thiết kế của những vật dụng hàng ngày', 'Don Norman', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Nghệ thuật – Kiến trúc'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thiết kế của những vật dụng hàng ngày' AND b.author = 'Don Norman');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tìm hiểu về nhiếp ảnh', 'Bryan Peterson', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Nghệ thuật – Kiến trúc'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tìm hiểu về nhiếp ảnh' AND b.author = 'Bryan Peterson');

-- Thơ
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nhật ký trong tù', 'Hồ Chí Minh', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nhật ký trong tù' AND b.author = 'Hồ Chí Minh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thơ Thơ – Gửi hương cho gió', 'Xuân Diệu', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thơ Thơ – Gửi hương cho gió' AND b.author = 'Xuân Diệu');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thơ Hồ Xuân Hương', 'Hồ Xuân Hương', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thơ Hồ Xuân Hương' AND b.author = 'Hồ Xuân Hương');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Từ ấy', 'Tố Hữu', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Từ ấy' AND b.author = 'Tố Hữu');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Lỡ bước sang ngang', 'Nguyễn Bính', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Lỡ bước sang ngang' AND b.author = 'Nguyễn Bính');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Chinh phụ ngâm', 'Đặng Trần Côn', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Chinh phụ ngâm' AND b.author = 'Đặng Trần Côn');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cung oán ngâm khúc', 'Nguyễn Gia Thiều', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cung oán ngâm khúc' AND b.author = 'Nguyễn Gia Thiều');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Con đường hẹp xuyên Oku', 'Matsuo Bashō', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Con đường hẹp xuyên Oku' AND b.author = 'Matsuo Bashō');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Lá cỏ', 'Walt Whitman', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Lá cỏ' AND b.author = 'Walt Whitman');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Gitanjali – Thơ dâng', 'Rabindranath Tagore', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Gitanjali – Thơ dâng' AND b.author = 'Rabindranath Tagore');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hoa của cái ác', 'Charles Baudelaire', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hoa của cái ác' AND b.author = 'Charles Baudelaire');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Evgeny Onegin', 'Alexander Pushkin', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Evgeny Onegin' AND b.author = 'Alexander Pushkin');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Điêu tàn', 'Chế Lan Viên', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Điêu tàn' AND b.author = 'Chế Lan Viên');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thơ Nguyễn Trãi: Quốc âm thi tập', 'Nguyễn Trãi', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thơ Nguyễn Trãi: Quốc âm thi tập' AND b.author = 'Nguyễn Trãi');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sữa và mật ong', 'Rupi Kaur', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thơ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sữa và mật ong' AND b.author = 'Rupi Kaur');

-- Tôn giáo – Tâm linh
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đường xưa mây trắng', 'Thích Nhất Hạnh', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Tôn giáo – Tâm linh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đường xưa mây trắng' AND b.author = 'Thích Nhất Hạnh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Phép lạ của sự tỉnh thức', 'Thích Nhất Hạnh', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tôn giáo – Tâm linh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Phép lạ của sự tỉnh thức' AND b.author = 'Thích Nhất Hạnh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bhagavad Gita', 'Vyasa', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Tôn giáo – Tâm linh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bhagavad Gita' AND b.author = 'Vyasa');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Kinh Pháp Cú', 'Đức Phật', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Tôn giáo – Tâm linh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Kinh Pháp Cú' AND b.author = 'Đức Phật');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hành trình về phương Đông', 'Baird T. Spalding', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tôn giáo – Tâm linh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hành trình về phương Đông' AND b.author = 'Baird T. Spalding');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tử thư Tây Tạng', 'Padmasambhava', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tôn giáo – Tâm linh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tử thư Tây Tạng' AND b.author = 'Padmasambhava');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Phật học phổ thông', 'Thích Thiện Hoa', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Tôn giáo – Tâm linh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Phật học phổ thông' AND b.author = 'Thích Thiện Hoa');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Kinh Thánh – Tân Ước', 'Nhiều tác giả', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Tôn giáo – Tâm linh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Kinh Thánh – Tân Ước' AND b.author = 'Nhiều tác giả');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cổ học tinh hoa', 'Ôn Như Nguyễn Văn Ngọc, Trần Lê Nhân', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Tôn giáo – Tâm linh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cổ học tinh hoa' AND b.author = 'Ôn Như Nguyễn Văn Ngọc, Trần Lê Nhân');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'An lạc từng bước chân', 'Thích Nhất Hạnh', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tôn giáo – Tâm linh'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'An lạc từng bước chân' AND b.author = 'Thích Nhất Hạnh');

-- Du lịch – Địa lý
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Xách ba lô lên và đi', 'Huyền Chip', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Xách ba lô lên và đi' AND b.author = 'Huyền Chip');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Vòng quanh thế giới trong 80 ngày', 'Jules Verne', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Vòng quanh thế giới trong 80 ngày' AND b.author = 'Jules Verne');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bảy năm ở Tây Tạng', 'Heinrich Harrer', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bảy năm ở Tây Tạng' AND b.author = 'Heinrich Harrer');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Vào hoang dã (Into the Wild)', 'Jon Krakauer', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Vào hoang dã (Into the Wild)' AND b.author = 'Jon Krakauer');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Trên đường (On the Road)', 'Jack Kerouac', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Trên đường (On the Road)' AND b.author = 'Jack Kerouac');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Du ký Marco Polo', 'Marco Polo', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Du ký Marco Polo' AND b.author = 'Marco Polo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Atlas địa lý Việt Nam', 'Nhiều tác giả', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Atlas địa lý Việt Nam' AND b.author = 'Nhiều tác giả');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Atlas thế giới và các châu lục', 'Nhiều tác giả', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Atlas thế giới và các châu lục' AND b.author = 'Nhiều tác giả');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Walden – Sống ở trong rừng', 'Henry David Thoreau', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Walden – Sống ở trong rừng' AND b.author = 'Henry David Thoreau');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Địa lý tự nhiên Việt Nam', 'Lê Bá Thảo', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Địa lý tự nhiên Việt Nam' AND b.author = 'Lê Bá Thảo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Chuyến du hành của chiếc Beagle', 'Charles Darwin', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Du lịch – Địa lý'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Chuyến du hành của chiếc Beagle' AND b.author = 'Charles Darwin');

-- Nấu ăn – Ẩm thực
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Miếng ngon Hà Nội', 'Vũ Bằng', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Nấu ăn – Ẩm thực'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Miếng ngon Hà Nội' AND b.author = 'Vũ Bằng');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Salt, Fat, Acid, Heat', 'Samin Nosrat', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Nấu ăn – Ẩm thực'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Salt, Fat, Acid, Heat' AND b.author = 'Samin Nosrat');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Joy of Cooking', 'Irma S. Rombauer', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Nấu ăn – Ẩm thực'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Joy of Cooking' AND b.author = 'Irma S. Rombauer');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Mastering the Art of French Cooking', 'Julia Child, Louisette Bertholle, Simone Beck', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Nấu ăn – Ẩm thực'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Mastering the Art of French Cooking' AND b.author = 'Julia Child, Louisette Bertholle, Simone Beck');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Kitchen Confidential', 'Anthony Bourdain', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Nấu ăn – Ẩm thực'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Kitchen Confidential' AND b.author = 'Anthony Bourdain');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cẩm nang nấu ăn', 'Nguyễn Dzoãn Cẩm Vân', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Nấu ăn – Ẩm thực'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cẩm nang nấu ăn' AND b.author = 'Nguyễn Dzoãn Cẩm Vân');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cooking for Geeks', 'Jeff Potter', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Nấu ăn – Ẩm thực'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cooking for Geeks' AND b.author = 'Jeff Potter');

-- Thể thao – Sức khỏe
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Sinh ra để chạy', 'Christopher McDougall', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thể thao – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Sinh ra để chạy' AND b.author = 'Christopher McDougall');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tôi nói gì khi nói về chạy bộ', 'Haruki Murakami', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thể thao – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tôi nói gì khi nói về chạy bộ' AND b.author = 'Haruki Murakami');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Moneyball', 'Michael Lewis', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thể thao – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Moneyball' AND b.author = 'Michael Lewis');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Open – Tự truyện', 'Andre Agassi', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thể thao – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Open – Tự truyện' AND b.author = 'Andre Agassi');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Fever Pitch', 'Nick Hornby', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Thể thao – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Fever Pitch' AND b.author = 'Nick Hornby');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Managing My Life', 'Alex Ferguson', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thể thao – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Managing My Life' AND b.author = 'Alex Ferguson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'My System – Hệ thống của tôi', 'Aron Nimzowitsch', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Thể thao – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'My System – Hệ thống của tôi' AND b.author = 'Aron Nimzowitsch');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Light on Yoga', 'B. K. S. Iyengar', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Thể thao – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Light on Yoga' AND b.author = 'B. K. S. Iyengar');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'The Inner Game of Tennis', 'W. Timothy Gallwey', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thể thao – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'The Inner Game of Tennis' AND b.author = 'W. Timothy Gallwey');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bobby Fischer dạy cờ vua', 'Bobby Fischer', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Thể thao – Sức khỏe'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bobby Fischer dạy cờ vua' AND b.author = 'Bobby Fischer');

-- Truyện tranh – Manga
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Doraemon', 'Fujiko F. Fujio', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Doraemon' AND b.author = 'Fujiko F. Fujio');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thám tử lừng danh Conan', 'Aoyama Gōshō', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thám tử lừng danh Conan' AND b.author = 'Aoyama Gōshō');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Dragon Ball – 7 viên ngọc rồng', 'Akira Toriyama', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Dragon Ball – 7 viên ngọc rồng' AND b.author = 'Akira Toriyama');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'One Piece', 'Oda Eiichiro', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'One Piece' AND b.author = 'Oda Eiichiro');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Naruto', 'Masashi Kishimoto', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Naruto' AND b.author = 'Masashi Kishimoto');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Slam Dunk', 'Takehiko Inoue', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Slam Dunk' AND b.author = 'Takehiko Inoue');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Đại chiến Titan', 'Isayama Hajime', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Đại chiến Titan' AND b.author = 'Isayama Hajime');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Death Note', 'Tsugumi Ohba, Takeshi Obata', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Death Note' AND b.author = 'Tsugumi Ohba, Takeshi Obata');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Fullmetal Alchemist', 'Hiromu Arakawa', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Fullmetal Alchemist' AND b.author = 'Hiromu Arakawa');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Những cuộc phiêu lưu của Tintin', 'Hergé', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Những cuộc phiêu lưu của Tintin' AND b.author = 'Hergé');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Asterix', 'René Goscinny, Albert Uderzo', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Asterix' AND b.author = 'René Goscinny, Albert Uderzo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Lucky Luke', 'Morris', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Lucky Luke' AND b.author = 'Morris');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thần đồng đất Việt', 'Lê Linh', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thần đồng đất Việt' AND b.author = 'Lê Linh');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Shin – Cậu bé bút chì', 'Yoshito Usui', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Shin – Cậu bé bút chì' AND b.author = 'Yoshito Usui');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nhóc Maruko', 'Momoko Sakura', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nhóc Maruko' AND b.author = 'Momoko Sakura');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Thanh gươm diệt quỷ', 'Koyoharu Gotouge', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Thanh gươm diệt quỷ' AND b.author = 'Koyoharu Gotouge');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Maus', 'Art Spiegelman', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Maus' AND b.author = 'Art Spiegelman');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Persepolis', 'Marjane Satrapi', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Truyện tranh – Manga'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Persepolis' AND b.author = 'Marjane Satrapi');

-- Ngoại ngữ
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'English Grammar in Use', 'Raymond Murphy', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'English Grammar in Use' AND b.author = 'Raymond Murphy');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Oxford Advanced Learner''s Dictionary', 'A. S. Hornby', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Oxford Advanced Learner''s Dictionary' AND b.author = 'A. S. Hornby');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Practical English Usage', 'Michael Swan', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Practical English Usage' AND b.author = 'Michael Swan');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'English Vocabulary in Use', 'Michael McCarthy, Felicity O''Dell', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'English Vocabulary in Use' AND b.author = 'Michael McCarthy, Felicity O''Dell');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Word Power Made Easy', 'Norman Lewis', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Word Power Made Easy' AND b.author = 'Norman Lewis');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Minna no Nihongo – Sơ cấp 1', '3A Corporation', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Minna no Nihongo – Sơ cấp 1' AND b.author = '3A Corporation');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giáo trình Hán ngữ', 'Dương Ký Châu', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giáo trình Hán ngữ' AND b.author = 'Dương Ký Châu');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giáo trình tiếng Hàn tổng hợp', 'Đại học Quốc gia Seoul', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giáo trình tiếng Hàn tổng hợp' AND b.author = 'Đại học Quốc gia Seoul');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Le Nouveau Taxi!', 'Guy Capelle, Robert Menand', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Le Nouveau Taxi!' AND b.author = 'Guy Capelle, Robert Menand');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Essential Grammar in Use', 'Raymond Murphy', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Essential Grammar in Use' AND b.author = 'Raymond Murphy');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Từ điển Anh – Việt', 'Lê Khả Kế, Nguyễn Văn Khang', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Từ điển Anh – Việt' AND b.author = 'Lê Khả Kế, Nguyễn Văn Khang');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Từ điển tiếng Việt', 'Hoàng Phê', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Ngoại ngữ'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Từ điển tiếng Việt' AND b.author = 'Hoàng Phê');

-- Giáo trình – Tham khảo
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cơ sở văn hóa Việt Nam', 'Trần Ngọc Thêm', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Giáo trình – Tham khảo'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cơ sở văn hóa Việt Nam' AND b.author = 'Trần Ngọc Thêm');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Cơ sở ngôn ngữ học và tiếng Việt', 'Mai Ngọc Chừ, Vũ Đức Nghiệu, Hoàng Trọng Phiến', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Giáo trình – Tham khảo'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Cơ sở ngôn ngữ học và tiếng Việt' AND b.author = 'Mai Ngọc Chừ, Vũ Đức Nghiệu, Hoàng Trọng Phiến');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Vật lý đại cương', 'Lương Duyên Bình', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Giáo trình – Tham khảo'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Vật lý đại cương' AND b.author = 'Lương Duyên Bình');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giáo trình Triết học Mác – Lênin', 'Bộ Giáo dục và Đào tạo', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Giáo trình – Tham khảo'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giáo trình Triết học Mác – Lênin' AND b.author = 'Bộ Giáo dục và Đào tạo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giáo trình Kinh tế chính trị Mác – Lênin', 'Bộ Giáo dục và Đào tạo', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Giáo trình – Tham khảo'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giáo trình Kinh tế chính trị Mác – Lênin' AND b.author = 'Bộ Giáo dục và Đào tạo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giáo trình Tư tưởng Hồ Chí Minh', 'Bộ Giáo dục và Đào tạo', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Giáo trình – Tham khảo'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giáo trình Tư tưởng Hồ Chí Minh' AND b.author = 'Bộ Giáo dục và Đào tạo');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giáo trình Pháp luật đại cương', 'Nguyễn Hợp Toàn', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Giáo trình – Tham khảo'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giáo trình Pháp luật đại cương' AND b.author = 'Nguyễn Hợp Toàn');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Logic học đại cương', 'Vương Tất Đạt', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Giáo trình – Tham khảo'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Logic học đại cương' AND b.author = 'Vương Tất Đạt');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Phương pháp nghiên cứu khoa học', 'Vũ Cao Đàm', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Giáo trình – Tham khảo'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Phương pháp nghiên cứu khoa học' AND b.author = 'Vũ Cao Đàm');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giáo trình Tâm lý học đại cương', 'Nguyễn Quang Uẩn', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Giáo trình – Tham khảo'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giáo trình Tâm lý học đại cương' AND b.author = 'Nguyễn Quang Uẩn');

-- Pháp luật
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bộ luật Dân sự 2015', 'Quốc hội nước CHXHCN Việt Nam', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Pháp luật'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bộ luật Dân sự 2015' AND b.author = 'Quốc hội nước CHXHCN Việt Nam');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bộ luật Hình sự 2015', 'Quốc hội nước CHXHCN Việt Nam', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Pháp luật'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bộ luật Hình sự 2015' AND b.author = 'Quốc hội nước CHXHCN Việt Nam');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hiến pháp nước CHXHCN Việt Nam năm 2013', 'Quốc hội nước CHXHCN Việt Nam', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Pháp luật'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hiến pháp nước CHXHCN Việt Nam năm 2013' AND b.author = 'Quốc hội nước CHXHCN Việt Nam');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Bộ luật Lao động 2019', 'Quốc hội nước CHXHCN Việt Nam', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Pháp luật'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Bộ luật Lao động 2019' AND b.author = 'Quốc hội nước CHXHCN Việt Nam');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Luật Giáo dục 2019', 'Quốc hội nước CHXHCN Việt Nam', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Pháp luật'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Luật Giáo dục 2019' AND b.author = 'Quốc hội nước CHXHCN Việt Nam');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Luật Doanh nghiệp 2020', 'Quốc hội nước CHXHCN Việt Nam', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Pháp luật'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Luật Doanh nghiệp 2020' AND b.author = 'Quốc hội nước CHXHCN Việt Nam');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Luật Sở hữu trí tuệ', 'Quốc hội nước CHXHCN Việt Nam', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Pháp luật'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Luật Sở hữu trí tuệ' AND b.author = 'Quốc hội nước CHXHCN Việt Nam');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Giáo trình Luật Hiến pháp Việt Nam', 'Trường Đại học Luật Hà Nội', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Pháp luật'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Giáo trình Luật Hiến pháp Việt Nam' AND b.author = 'Trường Đại học Luật Hà Nội');

-- Tiểu sử – Hồi ký
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Steve Jobs', 'Walter Isaacson', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Steve Jobs' AND b.author = 'Walter Isaacson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Elon Musk', 'Walter Isaacson', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Elon Musk' AND b.author = 'Walter Isaacson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Einstein: Cuộc đời và vũ trụ', 'Walter Isaacson', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Einstein: Cuộc đời và vũ trụ' AND b.author = 'Walter Isaacson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Leonardo da Vinci', 'Walter Isaacson', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Leonardo da Vinci' AND b.author = 'Walter Isaacson');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nhật ký Đặng Thùy Trâm', 'Đặng Thùy Trâm', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nhật ký Đặng Thùy Trâm' AND b.author = 'Đặng Thùy Trâm');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Nhật ký Anne Frank', 'Anne Frank', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Nhật ký Anne Frank' AND b.author = 'Anne Frank');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Hành trình dài đến tự do', 'Nelson Mandela', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Hành trình dài đến tự do' AND b.author = 'Nelson Mandela');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Trở thành (Becoming)', 'Michelle Obama', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Trở thành (Becoming)' AND b.author = 'Michelle Obama');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tự truyện Benjamin Franklin', 'Benjamin Franklin', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tự truyện Benjamin Franklin' AND b.author = 'Benjamin Franklin');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Madame Curie', 'Ève Curie', c.id, NULL, 5, 5, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Madame Curie' AND b.author = 'Ève Curie');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tự truyện Charlie Chaplin', 'Charlie Chaplin', c.id, NULL, 2, 2, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tự truyện Charlie Chaplin' AND b.author = 'Charlie Chaplin');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tự truyện Gandhi: Câu chuyện về những thí nghiệm với chân lý', 'Mohandas K. Gandhi', c.id, NULL, 3, 3, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tự truyện Gandhi: Câu chuyện về những thí nghiệm với chân lý' AND b.author = 'Mohandas K. Gandhi');
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
SELECT 'Tôi là Malala', 'Malala Yousafzai, Christina Lamb', c.id, NULL, 4, 4, NULL FROM categories c WHERE c.name = 'Tiểu sử – Hồi ký'
AND NOT EXISTS (SELECT 1 FROM books b WHERE b.title = 'Tôi là Malala' AND b.author = 'Malala Yousafzai, Christina Lamb');
