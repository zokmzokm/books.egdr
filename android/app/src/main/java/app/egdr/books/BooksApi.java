package app.egdr.books;

import org.json.JSONObject;

import java.io.ByteArrayOutputStream;
import java.io.InputStream;
import java.net.HttpURLConnection;
import java.net.URL;
import java.nio.charset.StandardCharsets;

final class BooksApi {
    private static final String BASE_URL = "http://127.0.0.1:8787";

    static final class Failure extends Exception {
        final int status;

        Failure(int status, String code) {
            super(code);
            this.status = status;
        }
    }

    JSONObject request(String method, String path, JSONObject body, String login, String reader)
            throws Exception {
        HttpURLConnection connection = (HttpURLConnection) new URL(BASE_URL + path).openConnection();
        try {
            connection.setRequestMethod(method);
            connection.setInstanceFollowRedirects(false);
            connection.setConnectTimeout(5000);
            connection.setReadTimeout(5000);
            connection.setUseCaches(false);
            connection.setRequestProperty("Accept", "application/json");
            if (login != null) connection.setRequestProperty("Authorization", "Bearer " + login);
            if (reader != null) connection.setRequestProperty("X-Reader-Token", reader);
            if (body != null) {
                connection.setDoOutput(true);
                connection.setRequestProperty("Content-Type", "application/json; charset=utf-8");
                try (var stream = connection.getOutputStream()) {
                    stream.write(body.toString().getBytes(StandardCharsets.UTF_8));
                }
            }
            int status = connection.getResponseCode();
            boolean ok = status >= 200 && status < 300;
            JSONObject result;
            try (InputStream stream = ok ? connection.getInputStream() : connection.getErrorStream()) {
                var bytes = new ByteArrayOutputStream();
                if (stream != null) {
                    byte[] buffer = new byte[4096];
                    int count;
                    while ((count = stream.read(buffer)) != -1) bytes.write(buffer, 0, count);
                }
                result = bytes.size() == 0 ? new JSONObject()
                        : new JSONObject(new String(bytes.toByteArray(), StandardCharsets.UTF_8));
            }
            if (!ok) throw new Failure(status, result.optString("error"));
            return result;
        } finally {
            connection.disconnect();
        }
    }
}
